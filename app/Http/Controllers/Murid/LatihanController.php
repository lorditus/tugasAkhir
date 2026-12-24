<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentQuestion;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LatihanController extends Controller
{
    /**
     * To-do: semua aktivitas (assessments + assignments) dari semua kelas murid.
     */
    public function index()
    {
        $student = Auth::user();

        $enrolledClasses = $student->enrolledClassrooms()
            ->where('class_members.status', 'active')
            ->with(['teachers.teacherProfile'])
            ->get();

        $classroomIds = $enrolledClasses->pluck('id');

        // Assessments dengan status pengerjaan murid ini
        $assessments = Assessment::whereIn('classroom_id', $classroomIds)
            ->with(['classroom', 'attempts' => fn($q) => $q->where('student_id', $student->id)])
            ->withCount('assessmentQuestions')
            ->get()
            ->map(function ($assessment) use ($student) {
                $latestAttempt = $assessment->attempts->sortByDesc('attempt_number')->first();
                $status = 'belum';
                if ($latestAttempt) {
                    $status = $latestAttempt->submitted_at ? 'selesai' : 'proses';
                }

                $ikon = match ($assessment->activity_type) {
                    'quiz'       => 'file-question',
                    'assessment' => 'clipboard-check',
                    default      => 'book-open',
                };

                return [
                    'id'              => $assessment->id,
                    'tugas_id'        => null,
                    'judul'           => $assessment->title,
                    'jenis'           => $assessment->activity_type_label,
                    'ikon'            => $ikon,
                    'deskripsi'       => $assessment->description ?? 'Latihan pembelajaran bahasa Jerman.',
                    'soal'            => $assessment->assessment_questions_count ?? $assessment->assessmentQuestions->count(),
                    'durasi'          => $assessment->duration_minutes ?? 15,
                    'tenggat'         => $assessment->deadline ? date('Y-m-d H:i', strtotime($assessment->deadline)) : '2026-12-31 23:59',
                    'status'          => $status,
                    'terlambat'       => $latestAttempt?->submitted_at && $assessment->deadline
                        ? $latestAttempt->submitted_at->gt($assessment->deadline)
                        : false,
                    'percobaan'       => $assessment->max_attempts === 0 || $assessment->max_attempts === null ? 'Bisa diulang' : $assessment->max_attempts . ' kesempatan',
                    'nilai'           => $latestAttempt?->score ? round($latestAttempt->score) : null,
                    'tanggal_selesai' => $latestAttempt?->submitted_at ? date('d M Y', strtotime($latestAttempt->submitted_at)) : null,
                    'url'             => route('murid.kelas.latihanDetail', ['id' => $assessment->classroom_id, 'latihanId' => $assessment->id]),
                    'kelas_nama'      => $assessment->classroom->name,
                    'kelas_id'        => $assessment->classroom_id,
                    'tipe'            => 'assessment',
                ];
            });

        // Assignments dengan status pengumpulan
        $assignments = Assignment::whereIn('classroom_id', $classroomIds)
            ->with(['classroom', 'submissions' => fn($q) => $q->where('student_id', $student->id)])
            ->get()
            ->map(function ($assignment) use ($student) {
                $submission = $assignment->submissions->first();
                $status = 'belum';
                if ($submission) {
                    $status = $submission->isGraded() ? 'selesai' : 'proses';
                }

                return [
                    'id'              => 1000 + $assignment->id,
                    'tugas_id'        => $assignment->id,
                    'judul'           => $assignment->title,
                    'jenis'           => 'Tugas',
                    'ikon'            => 'file-up',
                    'deskripsi'       => $assignment->description ?? 'Tugas upload berkas.',
                    'soal'            => 1,
                    'durasi'          => 60,
                    'tenggat'         => $assignment->deadline ? date('Y-m-d H:i', strtotime($assignment->deadline)) : '2026-12-31 23:59',
                    'status'          => $status,
                    'terlambat'       => $submission?->submitted_at && $assignment->deadline
                        ? $submission->submitted_at->gt($assignment->deadline)
                        : false,
                    'percobaan'       => 'Upload ' . ($assignment->allowed_file_types ?? 'Berkas'),
                    'nilai'           => $submission && $submission->score !== null ? round($submission->score) : null,
                    'tanggal_selesai' => $submission?->submitted_at ? date('d M Y', strtotime($submission->submitted_at)) : null,
                    'url'             => route('murid.kelas.tugasDetail', ['id' => $assignment->classroom_id, 'tugasId' => $assignment->id]),
                    'kelas_nama'      => $assignment->classroom->name,
                    'kelas_id'        => $assignment->classroom_id,
                    'tipe'            => 'tugas',
                ];
            });

        $kelasList = $enrolledClasses->map(function ($kelas) use ($assessments, $assignments) {
            $teacherName = $kelas->teachers->first()?->teacherProfile?->full_name 
                ?? 'Guru Bahasa Jerman';

            return [
                'id'        => $kelas->id,
                'nama'      => $kelas->name,
                'pengajar'  => $teacherName,
                'level'     => $kelas->level ?? 'A1',
                'aktivitas' => $assessments->where('kelas_id', $kelas->id)
                    ->merge($assignments->where('kelas_id', $kelas->id))
                    ->values()
                    ->all(),
            ];
        })->toArray();

        return view('murid.latihan.index', [
            'kelasList' => $kelasList,
        ]);
    }

    /** Halaman pengerjaan soal latihan/kuis/evaluasi */
    public function show(Request $request, int $classId, int $latihanId)
    {
        $student = Auth::user();

        $assessment = Assessment::with([
            'classroom.teachers.teacherProfile',
            'assessmentQuestions.question.options',
            'assessmentQuestions.question.answers',
        ])->where('classroom_id', $classId)->findOrFail($latihanId);

        // Pastikan murid terdaftar
        $isMember = $assessment->classroom->classMembers()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();
        abort_unless($isMember, 403, 'Anda tidak terdaftar di kelas ini.');

        // Cek attempt yang masih aktif (belum disubmit)
        $activeAttempt = AssessmentAttempt::where('assessment_id', $latihanId)
            ->where('student_id', $student->id)
            ->whereNull('submitted_at')
            ->latest('id')
            ->first();

        // Cek jumlah percobaan yang sudah disubmit
        $completedAttempts = AssessmentAttempt::where('assessment_id', $latihanId)
            ->where('student_id', $student->id)
            ->whereNotNull('submitted_at')
            ->count();

        // Ambil attempt terakhir yang sudah disubmit (untuk review hasil pengerjaan)
        $latestSubmittedAttempt = AssessmentAttempt::with('answers')
            ->where('assessment_id', $latihanId)
            ->where('student_id', $student->id)
            ->whereNotNull('submitted_at')
            ->latest('id')
            ->first();

        // Tutup latihan setelah tenggat. Hasil yang sudah dikumpulkan tetap bisa dibuka.
        if ($assessment->deadline && now()->isAfter($assessment->deadline) && $request->query('mode') !== 'review') {
            if ($latestSubmittedAttempt) {
                return redirect()->route('murid.kelas.latihanDetail', [
                    'id' => $classId,
                    'latihanId' => $latihanId,
                    'mode' => 'review',
                ])->with('error', 'Tenggat latihan sudah lewat. Kamu hanya bisa melihat hasil yang sudah dikumpulkan.');
            }

            return redirect()->route('murid.kelas.kelasDetail', $classId)
                ->with('error', 'Latihan sudah melewati tenggat dan tidak bisa dikerjakan lagi.');
        }

        $isReview = false;
        $studentAnswers = collect();

        $maxAttempts = $assessment->activity_type === 'quiz'
            ? 1
            : (int) ($assessment->max_attempts ?? 0);
        $attemptsExhausted = $maxAttempts > 0 && $completedAttempts >= $maxAttempts;
        $wantsReview = $request->query('mode') === 'review' && $latestSubmittedAttempt !== null;

        // Masuk ke Mode Review jika kesempatan sudah habis ATAU murid membuka Review Hasil
        if ($attemptsExhausted || $wantsReview) {
            $isReview = true;
            $attempt = $latestSubmittedAttempt;
            if ($latestSubmittedAttempt) {
                $studentAnswers = $latestSubmittedAttempt->answers->keyBy('question_id');
            }
        } elseif ($activeAttempt) {
            $attempt = $activeAttempt;
        } else {
            $attempt = AssessmentAttempt::create([
                'assessment_id'  => $latihanId,
                'student_id'     => $student->id,
                'attempt_number' => $completedAttempts + 1,
                'score'          => 0,
                'started_at'     => now(),
            ]);
        }

        $canRetry = $maxAttempts === 0 || $completedAttempts < $maxAttempts;

        $guru = $assessment->classroom->teachers->first()?->teacherProfile?->full_name
            ?? $assessment->classroom->teachers->first()?->username
            ?? 'Guru Pengajar';

        $durationMinutes = max(1, (int) ($assessment->duration_minutes ?? 15));
        $remainingSeconds = $durationMinutes * 60;
        if (!$isReview && $attempt && $attempt->started_at) {
            $elapsedSeconds = max(0, \Carbon\Carbon::parse($attempt->started_at)->diffInSeconds(now(), false));
            $remainingSeconds = max(0, ($durationMinutes * 60) - $elapsedSeconds);
        }

        return view('murid.kelas.latihanDetail', [
            'assessment'        => $assessment,
            'attempt'           => $attempt,
            'isReview'          => $isReview,
            'studentAnswers'    => $studentAnswers,
            'completedAttempts' => $completedAttempts,
            'canRetry'          => $canRetry,
            'showCorrect'       => (bool) ($assessment->show_correct_answers ?? true),
            'remainingSeconds'  => $remainingSeconds,
            'classId'           => $classId,
            'kelasId'           => $classId,
            'kelas'             => $assessment->classroom,
            'guru'              => $guru,
        ]);
    }

    /** Submit jawaban latihan / kuis / evaluasi */
    public function submit(Request $request, int $classId, int $latihanId)
    {
        $student = Auth::user();

        $assessment = Assessment::with([
            'classroom',
            'assessmentQuestions.question.options',
            'assessmentQuestions.question.answers',
        ])->where('classroom_id', $classId)->findOrFail($latihanId);

        // Pastikan murid masih anggota aktif kelas saat mengumpulkan
        $isMember = $assessment->classroom->classMembers()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();
        abort_unless($isMember, 403, 'Anda tidak terdaftar di kelas ini.');

        if ($assessment->deadline && now()->isAfter($assessment->deadline)) {
            return redirect()->route('murid.kelas.kelasDetail', $classId)
                ->with('error', 'Tenggat latihan sudah lewat. Jawaban tidak dapat dikumpulkan.');
        }

        $maxAttempts = $assessment->activity_type === 'quiz'
            ? 1
            : (int) ($assessment->max_attempts ?? 0);
        if ($maxAttempts > 0) {
            $completedCount = AssessmentAttempt::where('assessment_id', $latihanId)
                ->where('student_id', $student->id)
                ->whereNotNull('submitted_at')
                ->count();
            if ($completedCount >= $maxAttempts) {
                return redirect()->route('murid.kelas.latihanDetail', ['id' => $classId, 'latihanId' => $latihanId, 'mode' => 'review'])
                    ->with('error', 'Kesempatan mengerjakan aktivitas ini sudah habis.');
            }
        }

        $attemptId = $request->input('attempt_id');
        $attempt = AssessmentAttempt::where('id', $attemptId)
            ->where('student_id', $student->id)
            ->where('assessment_id', $latihanId)
            ->firstOrFail();

        $answers = $request->input('answers', []); // [question_id => selected_option_id OR text]

        $totalEarned = 0;
        $totalMax = 0;

        DB::transaction(function () use ($student, $assessment, $attempt, $answers, &$totalEarned, &$totalMax) {
            foreach ($assessment->assessmentQuestions as $aq) {
                $question = $aq->question;
                if (!$question) continue;

                $effectivePoints = (float) ($aq->points_override ?? $aq->points ?? $question->points ?? 0);
                $totalMax += $effectivePoints;

                $userAnswer = $answers[$question->id] ?? null;
                $pointsEarned = 0;

                if ($question->question_type === 'multiple_choice') {
                    if ($question->selection_mode === 'multiple' || is_array($userAnswer)) {
                        $selectedOptionIds = is_array($userAnswer) ? $userAnswer : (empty($userAnswer) ? [] : [$userAnswer]);
                        $selectedOptions = $question->options->whereIn('id', $selectedOptionIds);
                        
                        // Simpan JSON array of option IDs agar mode review dapat mendeteksi semua pilihan murid
                        $answerText = json_encode(array_values(array_map('intval', $selectedOptionIds)));
                        
                        $correctOptions = $question->options->filter(
                            fn ($option) => (float) $option->score_percentage > 0
                        );
                        $sumPercentage = $selectedOptions->sum('score_percentage');
                        $wrongSelections = $selectedOptions->filter(
                            fn ($option) => (float) $option->score_percentage <= 0
                        )->count();
                        $wrongPenalty = $correctOptions->count() > 0
                            ? $correctOptions->sum('score_percentage') / $correctOptions->count()
                            : 0;
                        $netPercentage = max(0, $sumPercentage - ($wrongSelections * $wrongPenalty));
                        $pointsEarned = min($effectivePoints, ($netPercentage / 100) * $effectivePoints);

                        AssessmentAnswer::create([
                            'attempt_id'    => $attempt->id,
                            'question_id'   => $question->id,
                            'answer_text'   => (string) $answerText,
                            'points_earned' => $pointsEarned,
                        ]);
                    } else {
                        $selectedOption = $question->options->firstWhere('id', $userAnswer);
                        $answerText = $selectedOption ? $selectedOption->option_text : ($userAnswer ?? '');
                        if ($selectedOption) {
                            $percentage = (float) $selectedOption->score_percentage;
                            $pointsEarned = ($percentage / 100) * $effectivePoints;
                        }

                        AssessmentAnswer::create([
                            'attempt_id'    => $attempt->id,
                            'question_id'   => $question->id,
                            'answer_text'   => (string) $answerText,
                            'points_earned' => $pointsEarned,
                        ]);
                    }
                } else {
                    // short_answer
                    $trimmedUserAnswer = trim((string)($userAnswer ?? ''));
                    $matchedAnswer = $question->answers->first(function ($ans) use ($trimmedUserAnswer) {
                        return strcasecmp(trim($ans->answer_text), $trimmedUserAnswer) === 0;
                    });

                    if ($matchedAnswer && $trimmedUserAnswer !== '') {
                        $percentage = (float) ($matchedAnswer->score_percentage ?? 100.00);
                        $pointsEarned = ($percentage / 100) * $effectivePoints;
                    }

                    AssessmentAnswer::create([
                        'attempt_id'    => $attempt->id,
                        'question_id'   => $question->id,
                        'answer_text'   => (string) ($userAnswer ?? ''),
                        'points_earned' => $pointsEarned,
                    ]);
                }

                $totalEarned += $pointsEarned;
            }

            // Hitung skor akhir skala 100
            // A zero-point legacy assessment must never grant a perfect score.
            $finalScore = $totalMax > 0 ? round(($totalEarned / $totalMax) * 100, 2) : 0.00;

            $attempt->update([
                'score'         => $finalScore,
                'submitted_at'  => now(),
                'cefr_level_id' => $student->studentProfile?->cefr_level_id,
            ]);
        });

        return redirect()->route('murid.kelas.kelasDetail', $classId)
            ->with('success', 'Jawaban berhasil dikumpulkan! Nilai Anda: ' . round($attempt->fresh()->score) . ' / 100');
    }
}
