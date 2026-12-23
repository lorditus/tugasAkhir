<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VocabularyController extends Controller
{
    /** Tampilkan daftar seluruh vocabulary dari materi yang diajar guru */
    public function index()
    {
        $teacher = Auth::user();

        // Ambil materi dari kelas-kelas yang diajar guru
        $classrooms = $teacher->taughtClassrooms()->with('materials.vocabularies')->get();
        $materials = $classrooms->flatMap->materials;

        // Ambil vocabulary yang dikelompokkan per materi
        $vocabulariesByMaterial = Material::whereIn('id', $materials->pluck('id'))
            ->whereHas('vocabularies')
            ->with('vocabularies')
            ->get();

        // Seluruh daftar vocabulary (untuk filter & total)
        $allVocabularies = Vocabulary::whereIn('material_id', $materials->pluck('id'))
            ->with('material')
            ->latest()
            ->get();

        return view('guru.vocabulary.index', [
            'materials'              => $materials,
            'vocabulariesByMaterial' => $vocabulariesByMaterial,
            'allVocabularies'        => $allVocabularies,
        ]);
    }

    /** Simpan kosakata baru */
    public function store(Request $request)
    {
        $teacher = Auth::user();

        $validated = $request->validate([
            'material_id'         => ['required', 'exists:materials,id'],
            'german_word'         => ['required', 'string', 'max:255'],
            'translation'         => ['required', 'string', 'max:255'],
            'example_sentence'    => ['nullable', 'string'],
            'example_translation' => ['nullable', 'string'],
        ]);

        // Pastikan guru ini yang mengajar materi ini
        $material = Material::findOrFail($validated['material_id']);
        $isTeacher = $material->classroom->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        Vocabulary::create($validated);

        return redirect()->route('guru.vocabulary.index')
            ->with('success', 'Kosakata "' . $validated['german_word'] . '" berhasil ditambahkan!');
    }

    /** Perbarui kosakata yang sudah ada */
    public function update(Request $request, int $id)
    {
        $teacher = Auth::user();

        $vocab = Vocabulary::with('material.classroom')->findOrFail($id);
        $isOwner = $vocab->material->classroom->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isOwner, 403);

        $validated = $request->validate([
            'material_id'         => ['required', 'exists:materials,id'],
            'german_word'         => ['required', 'string', 'max:255'],
            'translation'         => ['required', 'string', 'max:255'],
            'example_sentence'    => ['nullable', 'string'],
            'example_translation' => ['nullable', 'string'],
        ]);

        $targetMaterial = Material::with('classroom')->findOrFail($validated['material_id']);
        $isTargetTeacher = $targetMaterial->classroom->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTargetTeacher, 403);

        $vocab->update($validated);

        return redirect()->route('guru.vocabulary.index')
            ->with('success', 'Kosakata "' . $validated['german_word'] . '" berhasil diperbarui!');
    }

    /** Hapus kosakata */
    public function destroy(int $id)
    {
        $teacher = Auth::user();

        $vocab = Vocabulary::with('material.classroom')->findOrFail($id);
        $isTeacher = $vocab->material->classroom->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $vocab->delete();

        return redirect()->route('guru.vocabulary.index')
            ->with('success', 'Kosakata berhasil dihapus.');
    }
}
