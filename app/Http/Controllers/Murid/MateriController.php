<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
    /** Tampilkan detail materi (Google Classroom style) */
    public function show(int $classId, int $materiId)
    {
        $student = Auth::user();

        $material = Material::with([
            'classroom.classTeachers.teacher.teacherProfile',
            'category',
            'mediaItems',
            'vocabularies',
            'creator.teacherProfile',
        ])->where('classroom_id', $classId)->findOrFail($materiId);

        // Pastikan murid terdaftar di kelas
        $isMember = $material->classroom->classMembers()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();
        abort_unless($isMember, 403, 'Anda tidak terdaftar di kelas ini.');

        // Catat mulai dipelajari tanpa langsung menandai selesai 100%
        $progress = MaterialProgress::firstOrCreate(
            ['material_id' => $materiId, 'student_id' => $student->id],
            ['started_at' => now(), 'progress_percent' => 0]
        );

        $guru = $material->creator?->teacherProfile?->full_name 
            ?? $material->creator?->username
            ?? $material->classroom->classTeachers->first()?->teacher?->teacherProfile?->full_name 
            ?? $material->classroom->classTeachers->first()?->teacher?->username 
            ?? 'Guru Pengajar';

        return view('murid.kelas.materiDetail', [
            'kelasId'  => $classId,
            'kelas'    => $material->classroom,
            'guru'     => $guru,
            'material' => $material,
            'progress' => $progress,
        ]);
    }

    /** Update progress persen untuk materi */
    public function updateProgress(Request $request, int $classId, int $materiId)
    {
        $student = Auth::user();

        $material = Material::with('classroom')->where('classroom_id', $classId)->findOrFail($materiId);
        $isMember = $material->classroom->classMembers()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();
        abort_unless($isMember, 403, 'Anda tidak terdaftar di kelas ini.');

        $validated = $request->validate([
            'progress_percent' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $progress = MaterialProgress::firstOrCreate(
            ['material_id' => $materiId, 'student_id' => $student->id],
            ['started_at' => now(), 'progress_percent' => 0]
        );

        $newPercent = max((int) ($progress->progress_percent ?? 0), (int) $validated['progress_percent']);
        $progress->progress_percent = $newPercent;
        if ($newPercent >= 100 && !$progress->completed_at) {
            $progress->completed_at = now();
        }
        $progress->save();

        return response()->json([
            'ok'       => true,
            'progress' => $progress->progress_percent,
        ]);
    }
}
