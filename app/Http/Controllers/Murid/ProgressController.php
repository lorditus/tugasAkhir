<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\ProgressReport;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        // 1. Ambil kelas aktif yang diikuti murid
        $classrooms = $student->enrolledClassrooms()
            ->where('class_members.status', 'active')
            ->with(['assessments', 'assignments', 'materials.category'])
            ->get();

        $classroomIds = $classrooms->pluck('id');

        // 2. Kumpulkan semua materi dan assessment
        $allMaterials = Material::whereIn('classroom_id', $classroomIds)->with(['classroom', 'category'])->get();
        $allMaterialIds = $allMaterials->pluck('id');

        $materialProgress = MaterialProgress::where('student_id', $student->id)
            ->whereIn('material_id', $allMaterialIds)
            ->get()
            ->keyBy('material_id');

        $allAssessments = Assessment::whereIn('classroom_id', $classroomIds)->with('classroom')->get();
        $allAssessmentIds = $allAssessments->pluck('id');

        $assessmentAttempts = AssessmentAttempt::where('student_id', $student->id)
            ->whereIn('assessment_id', $allAssessmentIds)
            ->whereNotNull('submitted_at')
            ->get();

        $allAssignments = Assignment::whereIn('classroom_id', $classroomIds)->get();
        $allAssignmentIds = $allAssignments->pluck('id');

        $assignmentSubmissions = AssignmentSubmission::where('student_id', $student->id)
            ->whereIn('assignment_id', $allAssignmentIds)
            ->get();

        // 3. Ringkasan Keseluruhan
        $totalMaterials = $allMaterials->count();
        $completedMaterials = $materialProgress->where('progress_percent', 100)->count();

        $totalExercises = $allAssessments->count() + $allAssignments->count();
        $completedAssessmentsCount = $assessmentAttempts->pluck('assessment_id')->unique()->count();
        $completedExercises = $completedAssessmentsCount + $assignmentSubmissions->count();

        $avgScore = $assessmentAttempts->isNotEmpty() ? round($assessmentAttempts->avg('score')) : 0;
        $totalXp = ($completedMaterials * 50) + ($completedExercises * 100);

        // 4. Map Perjalanan Materi Belajar (Journey Steps)
        $journeySteps = $allMaterials->map(function ($m, $idx) use ($materialProgress) {
            $prog = $materialProgress->get($m->id);
            $percent = $prog?->progress_percent ?? 0;

            $statusClass = 'step-locked';
            $statusText = 'Belum dimulai';
            $badgeClass = 'status-pending';

            if ($percent >= 100) {
                $statusClass = 'step-completed';
                $statusText = 'Selesai';
                $badgeClass = 'status-completed';
            } elseif ($percent > 0) {
                $statusClass = 'step-active';
                $statusText = 'Sedang dipelajari';
                $badgeClass = 'status-active';
            }

            return [
                'index'        => str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT),
                'title'        => $m->title,
                'description'  => $m->description ?? 'Materi pembelajaran bahasa Jerman.',
                'category'     => $m->category->name ?? 'Wortschatz',
                'class_name'   => $m->classroom->name,
                'percent'      => $percent,
                'status_class' => $statusClass,
                'status_text'  => $statusText,
                'badge_class'  => $badgeClass,
                'url'          => route('murid.kelas.materiDetail', ['id' => $m->classroom_id, 'materiId' => $m->id]),
            ];
        });

        // 5. Progress per Kategori Materi
        $categories = ['Grammatik', 'Wortschatz', 'Lesen', 'Hören', 'Sprechen'];
        $categoryProgress = [];
        foreach ($categories as $cat) {
            $catMaterials = $allMaterials->filter(fn($m) => stripos($m->category?->name ?? '', $cat) !== false);
            $cTotal = $catMaterials->count();
            if ($cTotal > 0) {
                $cDone = $catMaterials->filter(fn($m) => ($materialProgress->get($m->id)?->progress_percent ?? 0) >= 100)->count();
                $cPercent = round(($cDone / $cTotal) * 100);
            } else {
                $cPercent = 0;
            }
            $categoryProgress[$cat] = [
                'total'   => $cTotal,
                'percent' => $cPercent,
            ];
        }

        // 6. Laporan Catatan Guru Terkini & Semua Report Kelas
        $latestReport = ProgressReport::where('student_id', $student->id)
            ->with(['classroom', 'teacher.teacherProfile'])
            ->latest()
            ->first();

        $classReports = ProgressReport::where('student_id', $student->id)
            ->whereIn('classroom_id', $classroomIds)
            ->with(['teacher.teacherProfile'])
            ->get()
            ->keyBy('classroom_id');

        return view('murid.progress.index', [
            'student'            => $student,
            'classrooms'         => $classrooms,
            'classReports'       => $classReports,
            'totalMaterials'     => $totalMaterials,
            'completedMaterials' => $completedMaterials,
            'totalExercises'     => $totalExercises,
            'completedExercises' => $completedExercises,
            'avgScore'           => $avgScore,
            'totalXp'            => $totalXp,
            'journeySteps'       => $journeySteps,
            'categoryProgress'   => $categoryProgress,
            'latestReport'       => $latestReport,
        ]);
    }

    /** Laporan resmi detail progres satu kelas untuk murid (Read-Only) */
    public function showClassReport(int $classId)
    {
        $student = Auth::user();

        $class = Classroom::with([
            'materials.category',
            'assessments.assessmentQuestions',
            'assignments',
            'teachers.teacherProfile',
        ])->findOrFail($classId);

        $isMember = $class->classMembers()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();
        abort_unless($isMember, 403, 'Anda bukan anggota aktif kelas ini.');

        // 1. Rekap Penilaian Latihan, Kuis, Evaluasi
        $assessments = $class->assessments->map(function ($assessment) use ($student) {
            $attempt = AssessmentAttempt::where('assessment_id', $assessment->id)
                ->where('student_id', $student->id)
                ->whereNotNull('submitted_at')
                ->latest()
                ->first();

            return [
                'id'           => $assessment->id,
                'title'        => $assessment->title,
                'type'         => $assessment->activity_type,
                'type_label'   => match($assessment->activity_type) {
                    'quiz'       => 'Kuis',
                    'assessment' => 'Evaluasi',
                    default      => 'Latihan',
                },
                'material'     => $assessment->material?->title ?? 'Materi Kelas',
                'attempt'      => $attempt,
                'score'        => $attempt ? round($attempt->score) : null,
                'status'       => $attempt ? 'Selesai' : 'Belum Dikerjakan',
                'status_class' => $attempt ? 'completed' : 'pending',
                'submitted_at' => $attempt?->submitted_at ? $attempt->submitted_at->format('d M Y, H:i') : null,
            ];
        });

        // 2. Rekap Penilaian Tugas Upload
        $assignments = $class->assignments->map(function ($assignment) use ($student) {
            $sub = AssignmentSubmission::where('assignment_id', $assignment->id)
                ->where('student_id', $student->id)
                ->first();

            return [
                'id'           => $assignment->id,
                'title'        => $assignment->title,
                'type'         => 'assignment',
                'type_label'   => 'Tugas',
                'material'     => 'Upload Berkas',
                'submission'   => $sub,
                'score'        => $sub && $sub->score !== null ? round($sub->score) : null,
                'status'       => $sub ? ($sub->isGraded() ? 'Dinilai' : 'Menunggu Nilai') : 'Belum Kumpul',
                'status_class' => $sub && $sub->isGraded() ? 'completed' : 'pending',
                'submitted_at' => $sub?->submitted_at ? $sub->submitted_at->format('d M Y, H:i') : null,
            ];
        });

        // 3. Rekap Progress Materi
        $materialIds = $class->materials->pluck('id');
        $totalMaterials = $materialIds->count();
        $completedMaterials = MaterialProgress::where('student_id', $student->id)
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

        // 5. Ambil Official Progress Report dari Guru
        $report = ProgressReport::where('classroom_id', $classId)
            ->where('student_id', $student->id)
            ->with(['teacher.teacherProfile'])
            ->first();

        // Data Guru Pengajar
        $mainTeacher = $class->teachers->first() ?? $report?->teacher;
        $teacherName = $mainTeacher?->teacherProfile?->full_name ?? $mainTeacher?->username ?? 'Guru Pengajar';

        $fullName = $student->studentProfile?->full_name ?? $student->username;
        $initials = collect(explode(' ', $fullName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');

        return view('murid.progress.report', [
            'class'              => $class,
            'student'            => [
                'id'             => $student->id,
                'student_id'     => 'STU-' . str_pad((string)$student->id, 4, '0', STR_PAD_LEFT),
                'name'           => $fullName,
                'email'          => $student->email,
                'avatar'         => $initials ?: 'ST',
                'level'          => $student->studentProfile?->cefrLevel?->code ?? $class->level ?? 'A1',
            ],
            'teacherName'        => $teacherName,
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
            'evalCount'          => $evalItems->count(),
            'evalAvg'            => $evalAvg ? round($evalAvg) : 0,
            'tugasCount'         => $assignments->count(),
            'tugasAvg'           => $tugasAvg ? round($tugasAvg) : 0,
            'finalScore'         => $finalScore,
        ]);
    }
}
