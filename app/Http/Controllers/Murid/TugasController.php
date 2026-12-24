<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    /** Tampilkan detail tugas + form upload */
    public function show(int $classId, int $tugasId)
    {
        $student = Auth::user();

        $task = Assignment::where('classroom_id', $classId)->findOrFail($tugasId);
        $class = Classroom::findOrFail($classId);

        $isMember = $class->classMembers()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();
        abort_unless($isMember, 403, 'Anda tidak terdaftar di kelas ini.');

        $mySubmission = AssignmentSubmission::where('assignment_id', $tugasId)
            ->where('student_id', $student->id)
            ->first();

        return view('murid.kelas.tugasDetail', [
            'kelasId'      => $classId,
            'kelas'        => $class,
            'task'         => $task,
            'mySubmission' => $mySubmission,
        ]);
    }

    /** Kumpulkan tugas atau revisi berkas */
    public function submit(Request $request, int $classId, int $tugasId)
    {
        $student = Auth::user();

        $task = Assignment::with('classroom')->where('classroom_id', $classId)->findOrFail($tugasId);

        $isMember = $task->classroom->classMembers()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();
        abort_unless($isMember, 403, 'Anda tidak terdaftar di kelas ini.');

        // Ekstensi yang diizinkan (default ke berkas umum jika belum diset)
        $allowedTypes = $task->allowed_types_array;
        if (empty($allowedTypes)) {
            $allowedTypes = ['PDF', 'DOCX', 'DOC', 'PPT', 'PPTX', 'ZIP', 'JPG', 'PNG'];
        }
        $allowedExtensions = $task->allowed_extensions_array;
        if (empty($allowedExtensions)) {
            return back()->withErrors([
                'file' => 'Guru belum menentukan format berkas yang valid untuk tugas ini.',
            ]);
        }

        $maxSizeKb = ($task->max_file_size_mb ?: 10) * 1024;

        $validated = $request->validate([
            'file'  => [
                'required',
                'file',
                'max:' . $maxSizeKb,
                'extensions:' . implode(',', $allowedExtensions),
                'mimes:' . implode(',', $allowedExtensions),
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'file.required' => 'Pilih berkas untuk dikumpulkan.',
            'file.extensions' => 'Format berkas tidak diizinkan. Format yang diizinkan: ' . implode(', ', $allowedTypes),
            'file.mimes'      => 'Isi berkas tidak sesuai dengan formatnya. Format yang diizinkan: ' . implode(', ', $allowedTypes),
            'file.max'      => 'Ukuran berkas melebihi batas ' . ($task->max_file_size_mb ?: 10) . ' MB.',
        ]);

        $existing = AssignmentSubmission::where('assignment_id', $tugasId)
            ->where('student_id', $student->id)
            ->first();

        $file = $request->file('file');
        $path = $file->store('submissions/' . $tugasId, 'public');

        // Hapus berkas lama jika murid mengirim revisi
        if ($existing && $existing->file_path && Storage::disk('public')->exists($existing->file_path)) {
            Storage::disk('public')->delete($existing->file_path);
        }

        $isLate = $task->deadline && now()->isAfter($task->deadline);

        // Cari atau perbarui (revisi) submission murid
        $submission = AssignmentSubmission::updateOrCreate(
            [
                'assignment_id' => $tugasId,
                'student_id'    => $student->id,
            ],
            [
                'file_path'     => $path,
                'file_name'     => $file->getClientOriginalName(),
                'file_size'     => $file->getSize(),
                'student_notes' => $validated['notes'] ?? null,
                'submitted_at'  => now(),
                'status'        => $isLate ? 'late' : 'submitted',
            ]
        );

        return back()->with('success', 'Tugas berhasil dikumpulkan!' . ($isLate ? ' (Terkirim Terlambat)' : ''));
    }

}
