<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;

class VocabularyController extends Controller
{
    /** Tampilkan daftar vocabulary dari seluruh kelas yang diikuti murid */
    public function index()
    {
        $student = Auth::user();

        // Ambil materi dari kelas-kelas murid aktif
        $classrooms = $student->enrolledClassrooms()
            ->where('class_members.status', 'active')
            ->with('materials.vocabularies')
            ->get();

        $materials = $classrooms->flatMap->materials;

        // Kosakata dikelompokkan per materi
        $vocabulariesByMaterial = Material::whereIn('id', $materials->pluck('id'))
            ->whereHas('vocabularies')
            ->with('vocabularies')
            ->get();

        // Seluruh daftar vocabulary
        $allVocabularies = Vocabulary::whereIn('material_id', $materials->pluck('id'))
            ->with('material')
            ->latest()
            ->get();

        return view('murid.vocabulary.index', [
            'vocabulariesByMaterial' => $vocabulariesByMaterial,
            'allVocabularies'        => $allVocabularies,
            'totalCount'             => $allVocabularies->count(),
        ]);
    }
}
