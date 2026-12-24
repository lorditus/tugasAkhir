<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    /** Simpan tugas baru ke kelas */
    public function store(Request $request, int $classId)
    {
        $teacher = Auth::user();

        $class = Classroom::findOrFail($classId);
        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline'    => ['required', 'date_format:Y-m-d\\TH:i', 'after:now'],
        ], [
            'deadline.required'    => 'Tenggat waktu wajib diisi.',
            'deadline.date_format' => 'Format tenggat waktu tidak valid.',
            'deadline.after'       => 'Tenggat waktu harus berada di masa depan.',
        ]);

        $maxPoints = (float) $request->input('max_points', $request->input('total_points', 100));
        $allowed = $request->input('allowed_file_types', $request->input('allowed_types', ['PDF', 'DOCX']));
        if (is_array($allowed)) {
            $allowedTypesStr = implode(',', array_map('strtoupper', $allowed));
        } else {
            $allowedTypesStr = (string) $allowed;
        }

        $fileSizeRaw = $request->input('max_file_size_mb', $request->input('max_file_size', 10));
        $fileSizeMb = (int) filter_var((string) $fileSizeRaw, FILTER_SANITIZE_NUMBER_INT) ?: 10;

        Assignment::create([
            'classroom_id'       => $classId,
            'created_by'         => $teacher->id,
            'title'              => $request->input('title'),
            'description'        => $request->input('description'),
            'deadline'           => $request->input('deadline') ? date('Y-m-d H:i:s', strtotime($request->input('deadline'))) : null,
            'max_points'         => $maxPoints,
            'allowed_file_types' => $allowedTypesStr,
            'max_file_size_mb'   => $fileSizeMb,
        ]);

        return redirect()->route('guru.kelas.detail', $classId)
            ->with('success', 'Tugas "' . $request->input('title') . '" berhasil diterbitkan!');
    }

    /** Daftar pengumpulan murid untuk satu tugas */
    public function show(int $classId, int $tugasId)
    {
        $teacher = Auth::user();

        $class = Classroom::findOrFail($classId);
        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403, 'Anda tidak memiliki akses ke kelas ini.');

        $task = Assignment::where('classroom_id', $classId)->findOrFail($tugasId);

        // Semua murid aktif di kelas + status pengumpulan mereka
        $students = $class->students()
            ->wherePivot('status', 'active')
            ->with([
                'studentProfile',
                'assignmentSubmissions' => fn($q) => $q->where('assignment_id', $tugasId),
            ])
            ->get()
            ->map(function ($student) use ($tugasId) {
                $submission = $student->assignmentSubmissions->first();
                return [
                    'student'    => $student,
                    'submission' => $submission,
                ];
            });

        $totalStudents = $students->count();
        $submittedStudents = $students->filter(fn($item) => !is_null($item['submission']));
        $submittedCount = $submittedStudents->count();
        $unsubmittedCount = $totalStudents - $submittedCount;
        $gradedCount = $submittedStudents->filter(fn($item) => $item['submission']->isGraded())->count();
        $needGradingCount = $submittedCount - $gradedCount;

        return view('guru.kelas.tugasSubmissions', [
            'class'            => $class,
            'task'             => $task,
            'students'         => $students,
            'totalStudents'    => $totalStudents,
            'submittedCount'   => $submittedCount,
            'unsubmittedCount' => $unsubmittedCount,
            'gradedCount'      => $gradedCount,
            'needGradingCount' => $needGradingCount,
        ]);
    }

    /** Simpan nilai dan feedback untuk pengumpulan murid */
    public function grade(Request $request, int $classId, int $tugasId)
    {
        $teacher = Auth::user();

        $class = Classroom::findOrFail($classId);
        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $task = Assignment::where('classroom_id', $classId)->findOrFail($tugasId);

        $validated = $request->validate([
            'student_id'       => ['required', 'exists:users,id'],
            'score'            => ['required', 'numeric', 'min:0', 'max:' . ($task->max_points ?: 100)],
            'teacher_feedback' => ['nullable', 'string', 'max:2000'],
            'feedback'         => ['nullable', 'string', 'max:2000'],
        ]);

        $feedbackText = $validated['teacher_feedback'] ?? $validated['feedback'] ?? null;

        $submission = AssignmentSubmission::where('assignment_id', $tugasId)
            ->where('student_id', $validated['student_id'])
            ->firstOrFail();

        $submission->update([
            'score'            => $validated['score'],
            'teacher_feedback' => $feedbackText,
            'status'           => 'graded',
            'graded_at'        => now(),
            'graded_by'        => $teacher->id,
        ]);

        $studentName = $submission->student?->studentProfile?->full_name 
            ?? $submission->student?->username 
            ?? 'Murid';

        return redirect()->route('guru.kelas.tugas.detail', ['id' => $classId, 'tugasId' => $tugasId])
            ->with('success', 'Nilai tugas untuk ' . $studentName . ' (' . round($validated['score']) . ' poin) berhasil disimpan!');
    }
}
