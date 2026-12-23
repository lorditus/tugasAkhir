<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class KalenderController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        $classrooms = $student->enrolledClassrooms()->get(['classrooms.id', 'classrooms.name']);
        $classroomIds = $classrooms->pluck('id');

        $dbAgendas = collect();

        // 1. Pengumuman guru yang telah dikirim ke murid sebagai notifikasi.
        $announcements = $classroomIds->isEmpty()
            ? collect()
            : Notification::where('user_id', $student->id)
                ->where(function ($query) use ($classroomIds) {
                    foreach ($classroomIds as $classroomId) {
                        $query->orWhere('title', 'like', "[Kelas #{$classroomId}] %");
                    }
                })
                ->latest()
                ->get();

        foreach ($announcements as $announcement) {
            preg_match('/^\[Kelas #(\d+)\]\s*/', $announcement->title, $matches);
            $classroomId = isset($matches[1]) ? (int) $matches[1] : null;
            $classroom = $classrooms->firstWhere('id', $classroomId);
            $title = preg_replace('/^\[Kelas #\d+\]\s*/', '', $announcement->title);

            $dbAgendas->push([
                'id'          => 'db-announcement-' . $announcement->id,
                'title'       => $title,
                'date'        => $announcement->created_at->format('Y-m-d'),
                'time'        => $announcement->created_at->format('H:i'),
                'category'    => 'Pengumuman',
                'status'      => 'Dibagikan guru',
                'description' => ($classroom?->name ?? 'Kelas') . ' · ' . \Illuminate\Support\Str::limit($announcement->message, 100),
                'url'         => $classroomId
                    ? route('murid.kelas.kelasDetail', $classroomId)
                    : route('murid.kelas.index'),
            ]);
        }

        // 2. Tugas (Assignment) + Status Pengumpulan + Status Reminder
        $assignments = Assignment::with('classroom')
            ->whereIn('classroom_id', $classroomIds)
            ->get();

        $submissions = AssignmentSubmission::where('student_id', $student->id)
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        foreach ($assignments as $task) {
            $dt = $task->deadline ?? $task->created_at;
            if (!$dt) continue;

            $sub = $submissions->get($task->id);
            $hasDeadline = $task->deadline !== null;
            $statusText = $sub
                ? ($sub->isGraded() ? 'Sudah Dinilai' : 'Sudah Dikumpulkan')
                : ($hasDeadline && now()->isAfter($task->deadline) ? 'Melewati Tenggat' : 'Belum Dikumpulkan');

            $dbAgendas->push([
                'id'             => 'db-task-' . $task->id,
                'title'          => $task->title,
                'date'           => $dt->format('Y-m-d'),
                'time'           => $dt->format('H:i'),
                'category'       => 'Tugas',
                'status'         => $statusText,
                'description'    => ($task->classroom?->name ?? 'Kelas') . ($hasDeadline ? ' · Tenggat: ' . $task->deadline->format('d M Y, H:i') : ''),
                'url'            => route('murid.kelas.tugasDetail', ['id' => $task->classroom_id, 'tugasId' => $task->id]),
            ]);
        }

        // 3. Latihan / Kuis / Evaluasi (Assessment) + Status Pengerjaan + Status Reminder
        $assessments = Assessment::with('classroom')
            ->whereIn('classroom_id', $classroomIds)
            ->get();

        $completedAssessmentIds = AssessmentAttempt::where('student_id', $student->id)
            ->whereIn('assessment_id', $assessments->pluck('id'))
            ->whereNotNull('submitted_at')
            ->pluck('assessment_id')
            ->unique()
            ->toArray();

        foreach ($assessments as $ex) {
            $dt = $ex->deadline ?? $ex->created_at;
            if (!$dt) continue;

            $isDone = in_array($ex->id, $completedAssessmentIds, true);
            $hasDeadline = $ex->deadline !== null;
            $cat = match ($ex->activity_type) {
                'quiz' => 'Kuis',
                default => 'Latihan',
            };
            $statusText = $isDone
                ? 'Selesai Dikerjakan'
                : ($hasDeadline && now()->isAfter($ex->deadline) ? 'Melewati Tenggat' : 'Belum Dikerjakan');

            $dbAgendas->push([
                'id'             => 'db-ex-' . $ex->id,
                'title'          => $ex->title,
                'date'           => $dt->format('Y-m-d'),
                'time'           => $dt->format('H:i'),
                'category'       => $cat,
                'status'         => $statusText,
                'description'    => ($ex->classroom?->name ?? 'Kelas') . ($hasDeadline ? ' · Tenggat: ' . $ex->deadline->format('d M Y, H:i') : ' · Tanpa tenggat'),
                'url'            => route('murid.kelas.latihanDetail', ['id' => $ex->classroom_id, 'latihanId' => $ex->id]),
            ]);
        }

        // 4. Materi Pembelajaran (hanya yang belum ditandai sudah dibaca / progress < 100%)
        $materials = Material::with('classroom')
            ->whereIn('classroom_id', $classroomIds)
            ->get();

        $readMaterialIds = MaterialProgress::where('student_id', $student->id)
            ->whereIn('material_id', $materials->pluck('id'))
            ->where('progress_percent', '>=', 100)
            ->pluck('material_id')
            ->toArray();

        foreach ($materials as $mat) {
            if (in_array($mat->id, $readMaterialIds, true)) {
                continue;
            }

            $dt = $mat->published_at ?? $mat->created_at ?? now();

            $dbAgendas->push([
                'id'             => 'db-mat-' . $mat->id,
                'title'          => $mat->title,
                'date'           => $dt->format('Y-m-d'),
                'time'           => $dt->format('H:i'),
                'category'       => 'Materi',
                'status'         => 'Belum Dibaca',
                'description'    => ($mat->classroom?->name ?? 'Kelas') . ($mat->description ? ' · ' . \Illuminate\Support\Str::limit($mat->description, 70) : ''),
                'url'            => route('murid.kelas.materiDetail', ['id' => $mat->classroom_id, 'materiId' => $mat->id]),
                'mark_read_url'  => route('murid.kelas.materi.progress', ['id' => $mat->classroom_id, 'materiId' => $mat->id]),
            ]);
        }

        return view('murid.kalender.index', [
            'dbAgendas' => $dbAgendas->values()->all(),
        ]);
    }
}
