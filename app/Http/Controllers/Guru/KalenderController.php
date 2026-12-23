<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Assignment;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;

class KalenderController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();
        $classroomIds = $teacher->taughtClassrooms()->pluck('classrooms.id');

        $dbAgendas = collect();

        // 1. Tugas (Assignment) di kelas yang diajar guru
        $assignments = Assignment::with('classroom')
            ->whereIn('classroom_id', $classroomIds)
            ->get();

        foreach ($assignments as $task) {
            $dt = $task->deadline ?? $task->created_at;
            if (!$dt) continue;

            $hasDeadline = $task->deadline !== null;
            $dbAgendas->push([
                'id'             => 'db-task-' . $task->id,
                'source'         => 'db',
                'title'          => $task->title,
                'date'           => $dt->format('Y-m-d'),
                'time'           => $dt->format('H:i'),
                'category'       => 'Tugas',
                'status'         => $hasDeadline ? 'Tenggat Pengumpulan' : 'Tugas Kelas',
                'description'    => ($task->classroom?->name ?? 'Kelas') . ($hasDeadline ? ' · Batas: ' . $task->deadline->format('d M Y, H:i') : ''),
                'url'            => route('guru.kelas.tugas.detail', ['id' => $task->classroom_id, 'tugasId' => $task->id]),
            ]);
        }

        // 2. Latihan / Kuis / Evaluasi (Assessment)
        $assessments = Assessment::with('classroom')
            ->whereIn('classroom_id', $classroomIds)
            ->get();

        foreach ($assessments as $ex) {
            $dt = $ex->deadline ?? $ex->created_at;
            if (!$dt) continue;

            $hasDeadline = $ex->deadline !== null;
            $cat = match ($ex->activity_type) {
                'quiz' => 'Kuis',
                default => 'Latihan',
            };

            $dbAgendas->push([
                'id'             => 'db-ex-' . $ex->id,
                'source'         => 'db',
                'title'          => $ex->title,
                'date'           => $dt->format('Y-m-d'),
                'time'           => $dt->format('H:i'),
                'category'       => $cat,
                'status'         => $hasDeadline ? 'Tenggat ' . $cat : ucfirst($ex->activity_type ?? 'Latihan'),
                'description'    => ($ex->classroom?->name ?? 'Kelas') . ($hasDeadline ? ' · Batas: ' . $ex->deadline->format('d M Y, H:i') : ' · Tanpa tenggat'),
                'url'            => route('guru.kelas.detail', $ex->classroom_id),
            ]);
        }

        // 3. Materi Pembelajaran
        $materials = Material::with('classroom')
            ->whereIn('classroom_id', $classroomIds)
            ->get();

        foreach ($materials as $mat) {
            $dt = $mat->published_at ?? $mat->created_at;
            if (!$dt) continue;

            $dbAgendas->push([
                'id'             => 'db-mat-' . $mat->id,
                'source'         => 'db',
                'title'          => $mat->title,
                'date'           => $dt->format('Y-m-d'),
                'time'           => $dt->format('H:i'),
                'category'       => 'Materi',
                'status'         => 'Dipublikasikan',
                'description'    => ($mat->classroom?->name ?? 'Kelas') . ($mat->description ? ' · ' . \Illuminate\Support\Str::limit($mat->description, 70) : ''),
                'url'            => route('guru.kelas.detail', $mat->classroom_id),
                'reminder_label' => null,
            ]);
        }

        return view('guru.kalender.index', [
            'dbAgendas' => $dbAgendas->values()->all(),
        ]);
    }
}
