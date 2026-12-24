<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\MaterialProgress;
use App\Models\Notification;
use App\Models\ProgressReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    /** Daftar semua kelas yang diajar guru (untuk memilih progress kelas) */
    public function index()
    {
        $teacher = Auth::user();

        $classrooms = $teacher->taughtClassrooms()
            ->withCount(['classMembers', 'progressReports'])
            ->get();

        return view('guru.progress.index', [
            'classes' => $classrooms,
        ]);
    }

    /** Progress murid-murid dalam satu kelas */
    public function showKelas(int $classId)
    {
        $teacher = Auth::user();

        $class = Classroom::with([
            'students.studentProfile',
            'assessments',
            'assignments',
            'progressReports',
        ])->findOrFail($classId);

        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $reports = ProgressReport::where('classroom_id', $classId)->get()->keyBy('student_id');

        $studentIds = $class->students->pluck('id');
        $assessmentIds = $class->assessments->pluck('id');
        $latestAttempts = AssessmentAttempt::whereIn('student_id', $studentIds)
            ->whereIn('assessment_id', $assessmentIds)
            ->whereNotNull('submitted_at')
            ->orderBy('id')
            ->get()
            ->groupBy('student_id')
            ->map(fn ($studentAttempts) => $studentAttempts->groupBy('assessment_id')->map->last());

        $expiredAssessments = $class->assessments
            ->filter(fn ($assessment) => $assessment->deadline && now()->isAfter($assessment->deadline));
        $classAssessments = $class->assessments;

        $students = $class->students->map(function ($student) use ($reports, $latestAttempts, $expiredAssessments, $classAssessments) {
            $hasReport = $reports->has($student->id);
            $fullName = $student->studentProfile?->full_name ?? $student->username;
            $initials = collect(explode(' ', $fullName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
            $studentAttempts = $latestAttempts->get($student->id, collect());
            $notDoneCount = $classAssessments->filter(
                fn ($assessment) => !$studentAttempts->has($assessment->id)
            )->count();
            $overdueNotDoneCount = $expiredAssessments->filter(
                fn ($assessment) => !$studentAttempts->has($assessment->id)
            )->count();
            $lateCount = $expiredAssessments->filter(function ($assessment) use ($studentAttempts) {
                $attempt = $studentAttempts->get($assessment->id);
                return $attempt && $attempt->submitted_at && $attempt->submitted_at->gt($assessment->deadline);
            })->count();

            return [
                'id'         => $student->id,
                'student_id' => 'STU-' . str_pad((string)$student->id, 4, '0', STR_PAD_LEFT),
                'name'       => $fullName,
                'avatar'     => $initials ?: 'ST',
                'status'     => $hasReport ? 'completed' : 'pending',
                'email'      => $student->email,
                'not_done'         => $notDoneCount,
                'overdue_not_done' => $overdueNotDoneCount,
                'late_exercises'   => $lateCount,
            ];
        });

        return view('guru.progress.kelas', [
            'class'    => $class,
            'students' => $students,
        ]);
    }

    /** Laporan detail progress satu murid di satu kelas */
    public function showReport(int $classId, int $studentId)
    {
        $viewer = Auth::user();
        $isAdmin = $viewer->role === 'admin';

        $class = Classroom::with([
            'materials.category',
            'assessments.assessmentQuestions',
            'assignments',
            'teachers.teacherProfile',
        ])->findOrFail($classId);

        $isTeacher = !$isAdmin && $class->classTeachers()->where('teacher_id', $viewer->id)->exists();
        abort_unless($isAdmin || $isTeacher, 403);

        $student = User::with('studentProfile')->findOrFail($studentId);

        $isMember = $class->classMembers()->where('student_id', $studentId)->exists();
        abort_unless($isMember, 404);

        $report = ProgressReport::where('classroom_id', $classId)
            ->where('student_id', $studentId)
            ->first();

        // 1. Rekap Penilaian Latihan, Kuis, Evaluasi
        $assessments = $class->assessments->map(function ($assessment) use ($studentId) {
            $attempt = AssessmentAttempt::where('assessment_id', $assessment->id)
                ->where('student_id', $studentId)
                ->whereNotNull('submitted_at')
                ->latest()
                ->first();

            return [
                'id'         => $assessment->id,
                'title'      => $assessment->title,
                'type'       => $assessment->activity_type,
                'type_label' => match($assessment->activity_type) {
                    'quiz'       => 'Kuis',
                    'assessment' => 'Evaluasi',
                    default      => 'Latihan',
                },
                'material'   => $assessment->material?->title ?? 'Materi Kelas',
                'attempt'      => $attempt,
                'score'        => $attempt ? round($attempt->score) : null,
                'status'       => $attempt && $attempt->submitted_at && $assessment->deadline && $attempt->submitted_at->gt($assessment->deadline)
                    ? 'Dikerjakan Terlambat'
                    : ($attempt ? 'Selesai' : (($assessment->deadline && now()->isAfter($assessment->deadline)) ? 'Tidak Dikerjakan · Tenggat Lewat' : 'Belum Selesai')),
                'status_class' => $attempt && $attempt->submitted_at && $assessment->deadline && $attempt->submitted_at->gt($assessment->deadline)
                    ? 'late'
                    : ($attempt ? 'completed' : (($assessment->deadline && now()->isAfter($assessment->deadline)) ? 'late' : 'pending')),
                'submitted_at' => $attempt?->submitted_at ? $attempt->submitted_at->format('d M Y') : null,
            ];
        });

        // 2. Rekap Penilaian Tugas Upload
        $assignments = $class->assignments->map(function ($assignment) use ($studentId) {
            $sub = AssignmentSubmission::where('assignment_id', $assignment->id)
                ->where('student_id', $studentId)
                ->first();

            return [
                'id'           => $assignment->id,
                'title'        => $assignment->title,
                'type'         => 'assignment',
                'type_label'   => 'Tugas',
                'material'     => 'Upload Berkas',
                'submission'   => $sub,
                'score'        => $sub && $sub->score !== null ? round($sub->score) : null,
                'status'       => $sub && $sub->submitted_at && $assignment->deadline && $sub->submitted_at->gt($assignment->deadline)
                    ? 'Dikumpulkan Terlambat'
                    : ($sub ? ($sub->isGraded() ? 'Dinilai' : 'Menunggu Nilai') : 'Belum Kumpul'),
                'status_class' => $sub && $sub->submitted_at && $assignment->deadline && $sub->submitted_at->gt($assignment->deadline)
                    ? 'late'
                    : ($sub && $sub->isGraded() ? 'completed' : 'pending'),
                'submitted_at' => $sub?->submitted_at ? date('d M Y', strtotime($sub->submitted_at)) : null,
            ];
        });

        // 3. Rekap Progress Materi
        $materialIds = $class->materials->pluck('id');
        $totalMaterials = $materialIds->count();
        $completedMaterials = MaterialProgress::where('student_id', $studentId)
            ->whereIn('material_id', $materialIds)
            ->where('progress_percent', 100)
            ->count();
        $materialPercent = $totalMaterials > 0 ? round(($completedMaterials / $totalMaterials) * 100) : 0;

        // 4. Hitung Rata-rata Skor per Jenis
        $latihanItems = $assessments->where('type', 'exercise');
        $kuisItems = $assessments->where('type', 'quiz');
        $evalItems = $assessments->where('type', 'assessment');

        $latihanAvg = $latihanItems->whereNotNull('score')->avg('score');
        $kuisAvg = $kuisItems->whereNotNull('score')->avg('score');
        $evalAvg = $evalItems->whereNotNull('score')->avg('score');
        $tugasAvg = $assignments->whereNotNull('score')->avg('score');

        $allScores = $assessments->pluck('score')->filter()->merge($assignments->pluck('score')->filter());
        $finalScore = $allScores->isNotEmpty() ? round($allScores->avg()) : 0;

        $reportTeacher = $report?->teacher;
        $classTeacher = $class->teachers->first();
        $teacherName = $reportTeacher?->teacherProfile?->full_name
            ?? $reportTeacher?->username
            ?? $classTeacher?->teacherProfile?->full_name
            ?? $classTeacher?->username
            ?? 'Belum ditentukan';

        $fullName = $student->studentProfile?->full_name ?? $student->username;
        $initials = collect(explode(' ', $fullName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');

        $studentData = [
            'id'             => $student->id,
            'student_id'     => 'STU-' . str_pad((string)$student->id, 4, '0', STR_PAD_LEFT),
            'name'           => $fullName,
            'email'          => $student->email,
            'avatar'         => $initials ?: 'ST',
            'cefr_level_id'  => $student->studentProfile?->cefr_level_id ?? 1,
            'level'          => $student->studentProfile?->cefrLevel?->code ?? $class->level ?? 'A1',
            'nis'            => 'NIS-' . str_pad((string)$student->id, 5, '0', STR_PAD_LEFT),
            'title'          => $report?->title ?? ('Laporan Perkembangan — ' . $class->name),
            'period_start'   => $report?->period_start ? $report->period_start->format('Y-m-d') : now()->startOfMonth()->format('Y-m-d'),
            'period_end'     => $report?->period_end ? $report->period_end->format('Y-m-d') : now()->endOfMonth()->format('Y-m-d'),
            'period_display' => ($report && $report->period_start && $report->period_end)
                                ? ($report->period_start->format('d M Y') . ' — ' . $report->period_end->format('d M Y'))
                                : (now()->startOfMonth()->format('d M Y') . ' — ' . now()->endOfMonth()->format('d M Y')),
            'updated_at'     => $report?->updated_at ? $report->updated_at->format('d M Y, H:i') : null,
            'note'           => $report?->note ?? 'Siswa menunjukkan perkembangan yang baik dalam pembelajaran bahasa Jerman.',
        ];

        return view('guru.progress.report', [
            'class'              => $class,
            'student'            => $studentData,
            'report'             => $report,
            'assessments'        => $assessments,
            'assignments'        => $assignments,
            'allItems'           => $assessments->concat($assignments),
            'totalMaterials'     => $totalMaterials,
            'completedMaterials' => $completedMaterials,
            'materialPercent'    => $materialPercent,
            'latihanCount'       => $latihanItems->count(),
            'latihanAvg'         => $latihanAvg ? round($latihanAvg) : 0,
            'kuisCount'          => $kuisItems->count(),
            'kuisAvg'            => $kuisAvg ? round($kuisAvg) : 0,
            'tugasCount'         => $assignments->count(),
            'tugasAvg'           => $tugasAvg ? round($tugasAvg) : 0,
            'evalCount'          => $evalItems->count(),
            'evalAvg'            => $evalAvg ? round($evalAvg) : 0,
            'finalScore'         => $finalScore,
            'teacherName'        => $teacherName,
            'isAdmin'            => $isAdmin,
            'cefrLevels'         => \App\Models\CefrLevel::orderBy('id')->get(),
        ]);
    }

    /** Simpan / update laporan perkembangan murid */
    public function storeReport(Request $request, int $classId, int $studentId)
    {
        $teacher = Auth::user();

        $class = Classroom::findOrFail($classId);
        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $validated = $request->validate([
            'title'         => ['nullable', 'string', 'max:255'],
            'period_start'  => ['nullable', 'date'],
            'period_end'    => ['nullable', 'date'],
            'cefr_level_id' => ['nullable', 'integer', 'exists:cefr_levels,id'],
            'note'          => ['required', 'string', 'max:3000'],
        ]);

        if (!empty($validated['cefr_level_id'])) {
            \App\Models\StudentProfile::updateOrCreate(
                ['user_id' => $studentId],
                ['cefr_level_id' => $validated['cefr_level_id']]
            );
        }

        $reportTitle = !empty($validated['title']) ? trim($validated['title']) : ('Laporan Perkembangan — ' . $class->name);
        $periodStart = !empty($validated['period_start']) ? $validated['period_start'] : now()->startOfMonth()->toDateString();
        $periodEnd = !empty($validated['period_end']) ? $validated['period_end'] : now()->endOfMonth()->toDateString();

        ProgressReport::updateOrCreate(
            [
                'classroom_id' => $classId,
                'student_id'   => $studentId,
            ],
            [
                'teacher_id'   => $teacher->id,
                'title'        => $reportTitle,
                'period_start' => $periodStart,
                'period_end'   => $periodEnd,
                'note'         => $validated['note'],
            ]
        );

        // Notifikasi untuk murid
        try {
            Notification::create([
                'user_id' => $studentId,
                'title'   => 'Laporan Perkembangan Baru: ' . $class->name,
                'message' => 'Guru telah memperbarui progress report belajar Anda untuk kelas ' . $class->name . '. Silakan cek di menu Progres Belajar.',
            ]);
        } catch (\Throwable $e) {
            // Abaikan jika ada error constraint
        }

        return redirect()->route('guru.progress.report', ['classId' => $classId, 'studentId' => $studentId])
            ->with('success', 'Progress report dan catatan guru berhasil disimpan!');
    }
}
