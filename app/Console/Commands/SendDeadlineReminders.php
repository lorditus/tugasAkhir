<?php

namespace App\Console\Commands;

use App\Mail\DeadlineReminderMail;
use App\Mail\NewClassActivityMail;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendDeadlineReminders extends Command
{
    protected $signature = 'app:send-deadline-reminders
                            {--hours=24 : Kirim pengingat untuk tenggat dalam X jam ke depan}
                            {--test= : Kirim 1 email tes template reminder ke alamat email tertentu}';

    protected $description = 'Mengirim email dan notifikasi pengingat otomatis untuk tugas dan latihan yang mendekati tenggat.';

    public function handle(): int
    {
        if ($testEmail = $this->option('test')) {
            try {
                Mail::to($testEmail)->send(new DeadlineReminderMail(
                    studentName: 'Murid Uji Coba',
                    className: 'Kelas Bahasa Jerman A1',
                    itemType: 'Tugas',
                    itemTitle: 'Latihan Menulis Perkenalan Diri',
                    deadline: now()->addHours(12),
                    actionUrl: url('/'),
                ));
                $this->info("Email tes berhasil dikirim ke {$testEmail}!");
                return self::SUCCESS;
            } catch (\Throwable $e) {
                $this->error("Gagal mengirim email tes ke {$testEmail}: " . $e->getMessage());
                return self::FAILURE;
            }
        }

        $hours = max(1, (int) $this->option('hours'));
        $now = now();
        $until = now()->addHours($hours);
        $recentSince = $now->copy()->subHours($hours);

        $sentCount = 0;
        $missingEmailCount = 0;
        $duplicateCount = 0;
        $failedCount = 0;

        // 1. Cek Tugas (Assignment) dengan deadline antara sekarang s/d +X jam
        $assignments = Assignment::with(['classroom.students.studentProfile'])
            ->whereNotNull('deadline')
            ->whereBetween('deadline', [$now, $until])
            ->get();

        foreach ($assignments as $assignment) {
            if (!$assignment->classroom) {
                continue;
            }

            $submittedStudentIds = AssignmentSubmission::where('assignment_id', $assignment->id)
                ->pluck('student_id')
                ->toArray();

            $notifTitle = "[Reminder Tugas #{$assignment->id}] Tenggat: {$assignment->title}";

            foreach ($assignment->classroom->students as $student) {
                if (in_array($student->id, $submittedStudentIds, true)) {
                    continue;
                }

                $result = $this->notifyStudent(
                    student: $student,
                    notifTitle: $notifTitle,
                    className: $assignment->classroom->name,
                    itemType: 'Tugas',
                    itemTitle: $assignment->title,
                    deadline: $assignment->deadline,
                    actionUrl: route('murid.kelas.tugasDetail', [
                        'id'      => $assignment->classroom_id,
                        'tugasId' => $assignment->id,
                    ]),
                );

                $this->countResult($result, $sentCount, $missingEmailCount, $duplicateCount, $failedCount);
            }
        }

        // 2. Cek Latihan / Kuis / Evaluasi (Assessment) dengan deadline antara sekarang s/d +X jam
        $assessments = Assessment::with(['classroom.students.studentProfile'])
            ->whereNotNull('deadline')
            ->whereBetween('deadline', [$now, $until])
            ->get();

        foreach ($assessments as $assessment) {
            if (!$assessment->classroom) {
                continue;
            }

            $completedStudentIds = AssessmentAttempt::where('assessment_id', $assessment->id)
                ->whereNotNull('submitted_at')
                ->pluck('student_id')
                ->unique()
                ->toArray();

            $typeLabel = $assessment->activity_type_label ?? 'Latihan';
            $notifTitle = "[Reminder {$typeLabel} #{$assessment->id}] Tenggat: {$assessment->title}";

            foreach ($assessment->classroom->students as $student) {
                if (in_array($student->id, $completedStudentIds, true)) {
                    continue;
                }

                $result = $this->notifyStudent(
                    student: $student,
                    notifTitle: $notifTitle,
                    className: $assessment->classroom->name,
                    itemType: $typeLabel,
                    itemTitle: $assessment->title,
                    deadline: $assessment->deadline,
                    actionUrl: route('murid.kelas.latihanDetail', [
                        'id'        => $assessment->classroom_id,
                        'latihanId' => $assessment->id,
                    ]),
                );

                $this->countResult($result, $sentCount, $missingEmailCount, $duplicateCount, $failedCount);
            }
        }

        // 2b. Beri tahu murid tentang latihan/kuis/evaluasi yang baru diposting,
        // termasuk latihan yang tidak memiliki deadline.
        $newAssessments = Assessment::with(['classroom.students.studentProfile'])
            ->whereBetween('created_at', [$recentSince, $now])
            ->whereNull('deadline')
            ->get();

        foreach ($newAssessments as $assessment) {
            if (!$assessment->classroom) {
                continue;
            }

            $completedStudentIds = AssessmentAttempt::where('assessment_id', $assessment->id)
                ->whereNotNull('submitted_at')
                ->pluck('student_id')
                ->unique()
                ->toArray();

            foreach ($assessment->classroom->students as $student) {
                if (in_array($student->id, $completedStudentIds, true)) {
                    continue;
                }

                $result = $this->notifyNewActivity(
                    student: $student,
                    notifTitle: "[Aktivitas Baru #{$assessment->id}] Latihan: {$assessment->title}",
                    className: $assessment->classroom->name,
                    itemType: $assessment->activity_type_label ?? 'Latihan',
                    itemTitle: $assessment->title,
                    description: $assessment->description,
                    publishedAt: $assessment->created_at ?? $now,
                    actionUrl: route('murid.kelas.latihanDetail', [
                        'id' => $assessment->classroom_id,
                        'latihanId' => $assessment->id,
                    ]),
                );

                $this->countResult($result, $sentCount, $missingEmailCount, $duplicateCount, $failedCount);
            }
        }

        // 3. Cek Materi (Material) yang baru diposting dalam X jam terakhir
        $materials = Material::with(['classroom.students.studentProfile'])
            ->where(function ($q) use ($recentSince, $now) {
                $q->whereBetween('published_at', [$recentSince, $now])
                  ->orWhere(function ($q2) use ($recentSince, $now) {
                      $q2->whereNull('published_at')
                         ->whereBetween('created_at', [$recentSince, $now]);
                  });
            })
            ->get();

        foreach ($materials as $material) {
            if (!$material->classroom) {
                continue;
            }

            $readStudentIds = MaterialProgress::where('material_id', $material->id)
                ->where('progress_percent', '>=', 100)
                ->pluck('student_id')
                ->toArray();

            $notifTitle = "[Reminder Materi #{$material->id}] Materi Baru: {$material->title}";
            $postedAt = $material->published_at ?? $material->created_at ?? now();

            foreach ($material->classroom->students as $student) {
                if (in_array($student->id, $readStudentIds, true)) {
                    continue;
                }

                $result = $this->notifyStudent(
                    student: $student,
                    notifTitle: $notifTitle,
                    className: $material->classroom->name,
                    itemType: 'Materi',
                    itemTitle: $material->title,
                    deadline: $postedAt,
                    actionUrl: route('murid.kelas.materiDetail', [
                        'id'       => $material->classroom_id,
                        'materiId' => $material->id,
                    ]),
                );

                $this->countResult($result, $sentCount, $missingEmailCount, $duplicateCount, $failedCount);
            }
        }

        $this->info("Reminder selesai. Terkirim: {$sentCount}, Dilewati (email kosong): {$missingEmailCount}, Dilewati (notifikasi sudah tercatat): {$duplicateCount}, Gagal: {$failedCount}.");

        return self::SUCCESS;
    }

    private function notifyStudent($student, string $notifTitle, string $className, string $itemType, string $itemTitle, $deadline, string $actionUrl): string
    {
        if (empty($student->email)) {
            return 'no_email';
        }

        // Anti-duplikasi: cek apakah pengingat untuk item ini sudah pernah dibuat untuk murid ini
        $alreadySent = Notification::where('user_id', $student->id)
            ->where('title', $notifTitle)
            ->exists();

        if ($alreadySent) {
            return 'duplicate';
        }

        $studentName = $student->studentProfile?->full_name ?? $student->username;

        try {
            Mail::to($student->email)->send(new DeadlineReminderMail(
                studentName: $studentName,
                className: $className,
                itemType: $itemType,
                itemTitle: $itemTitle,
                deadline: $deadline,
                actionUrl: $actionUrl,
            ));

            $notifMessage = $itemType === 'Materi'
                ? "Materi baru \"{$itemTitle}\" telah diposting di kelas {$className} pada {$deadline->format('d M Y, H:i')}. Yuk segera pelajari!"
                : "{$itemType} \"{$itemTitle}\" di kelas {$className} akan berakhir pada {$deadline->format('d M Y, H:i')}. Segera kerjakan sebelum tenggat!";

            Notification::create([
                'user_id' => $student->id,
                'title'   => $notifTitle,
                'message' => $notifMessage,
            ]);

            return 'sent';
        } catch (\Throwable $e) {
            Log::warning("Gagal mengirim email reminder ke {$student->email}: " . $e->getMessage());
            $this->warn("Gagal kirim ke {$student->email}: {$e->getMessage()}");
            return 'failed';
        }
    }

    private function notifyNewActivity($student, string $notifTitle, string $className, string $itemType, string $itemTitle, ?string $description, $publishedAt, string $actionUrl): string
    {
        if (empty($student->email)) {
            return 'no_email';
        }

        if (Notification::where('user_id', $student->id)->where('title', $notifTitle)->exists()) {
            return 'duplicate';
        }

        try {
            Mail::to($student->email)->send(new NewClassActivityMail(
                studentName: $student->studentProfile?->full_name ?? $student->username,
                className: $className,
                itemType: $itemType,
                itemTitle: $itemTitle,
                description: $description,
                actionUrl: $actionUrl,
                publishedAt: $publishedAt,
            ));

            Notification::create([
                'user_id' => $student->id,
                'title' => $notifTitle,
                'message' => "{$itemType} baru '{$itemTitle}' telah diposting di kelas {$className}.",
            ]);

            return 'sent';
        } catch (\Throwable $e) {
            Log::warning("Gagal mengirim email aktivitas baru ke {$student->email}: " . $e->getMessage());
            $this->warn("Gagal kirim aktivitas baru ke {$student->email}: {$e->getMessage()}");
            return 'failed';
        }
    }

    private function countResult(string $result, int &$sent, int &$missingEmail, int &$duplicate, int &$failed): void
    {
        if ($result === 'sent') {
            $sent++;
        } elseif ($result === 'no_email') {
            $missingEmail++;
        } elseif ($result === 'duplicate') {
            $duplicate++;
        } else {
            $failed++;
        }
    }
}
