<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Assessment;
use App\Models\AssessmentQuestion;
use App\Models\Notification;
use App\Models\QuestionBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LatihanController extends Controller
{
    /** Form buat latihan dari bank soal */
    public function create(int $classId)
    {
        $teacher = Auth::user();

        $class = Classroom::findOrFail($classId);
        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        // Semua bank soal milik guru ini beserta soal-soalnya
        $banks = QuestionBank::where('created_by', $teacher->id)
            ->with(['questions.options', 'questions.answers'])
            ->get();

        return view('guru.kelas.buatLatihan', [
            'class'        => $class,
            'banks'        => $banks,
            'allQuestions' => $banks->flatMap->questions,
        ]);
    }

    /** Simpan latihan baru ke kelas */
    public function store(Request $request, int $classId)
    {
        $teacher = Auth::user();

        $class = Classroom::findOrFail($classId);
        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $typeRaw = $request->input('activity_type', $request->input('type', 'exercise'));
        $type = strtolower((string)$typeRaw);
        if (!in_array($type, ['exercise', 'quiz'], true)) {
            $type = 'exercise';
        }

        $duration = $request->input('duration_minutes', $request->input('duration', 15));
        $attemptsInput = $request->input('max_attempts', $request->input('attempts'));
        $attempts = 0;
        if ($attemptsInput !== null && $attemptsInput !== '' && $attemptsInput !== 'Tidak terbatas') {
            $cleaned = preg_replace('/[^0-9]/', '', (string)$attemptsInput);
            $attempts = $cleaned !== '' ? (int)$cleaned : 0;
        }
        if ($type === 'quiz') {
            $attempts = 1;
        }

        $showAnswers = $request->has('show_correct_answers') ? (bool) $request->input('show_correct_answers') : true;

        $request->merge([
            'activity_type'        => $type,
            'duration_minutes'     => $duration ? (int)$duration : 15,
            'max_attempts'         => $attempts,
            'show_correct_answers' => $showAnswers,
        ]);

        $validated = $request->validate([
            'title'                => ['required', 'string', 'max:255'],
            'description'          => ['nullable', 'string'],
            'activity_type'        => ['required', 'in:exercise,quiz'],
            'duration_minutes'     => ['nullable', 'integer', 'min:1', 'max:300'],
            'max_attempts'         => ['nullable', 'integer', 'min:0'],
            'show_correct_answers' => ['nullable', 'boolean'],
            'deadline'             => ['nullable', 'date_format:Y-m-d\\TH:i', 'after:now'],
            'selected_questions'   => ['required', 'array', 'min:1'],
            'selected_questions.*' => ['exists:questions,id'],
            'question_points'      => ['nullable', 'array'],
            'question_points.*'    => ['nullable', 'numeric', 'min:0'],
        ], [
            'title.required'              => 'Judul latihan wajib diisi.',
            'selected_questions.required' => 'Pilih minimal 1 soal dari bank soal.',
            'selected_questions.min'      => 'Pilih minimal 1 soal dari bank soal.',
            'deadline.date_format'        => 'Format deadline tidak valid.',
            'deadline.after'              => 'Deadline harus berada di masa depan.',
        ]);

        $questionPoints = $validated['question_points'] ?? [];
        $totalPoints = collect($validated['selected_questions'])->sum(function ($questionId) use ($questionPoints) {
            $input = $questionPoints[$questionId] ?? null;
            return $input === null || $input === '' ? 10.0 : (float) $input;
        });

        if ($totalPoints <= 0) {
            return back()->withInput()->withErrors([
                'question_points' => 'Total bobot poin harus lebih dari 0. Isi bobot soal atau kosongkan agar memakai bobot default 10 poin.',
            ]);
        }

        $assessment = DB::transaction(function () use ($validated, $questionPoints, $totalPoints, $classId, $teacher) {
            $deadlineVal = !empty($validated['deadline']) ? date('Y-m-d H:i:s', strtotime($validated['deadline'])) : null;

            $assessment = Assessment::create([
                'classroom_id'         => $classId,
                'created_by'           => $teacher->id,
                'title'                => $validated['title'],
                'description'          => $validated['description'] ?? null,
                'activity_type'        => $validated['activity_type'],
                'total_points'         => $totalPoints,
                'duration_minutes'     => $validated['duration_minutes'] ?? 15,
                'max_attempts'         => $validated['max_attempts'] ?? 0,
                'show_correct_answers' => $validated['show_correct_answers'] ?? true,
                'deadline'             => $deadlineVal,
            ]);

            foreach ($validated['selected_questions'] as $order => $questionId) {
                $inputPoints = $questionPoints[$questionId] ?? null;
                $points = $inputPoints === null || $inputPoints === '' ? 10.0 : (float) $inputPoints;

                AssessmentQuestion::create([
                    'assessment_id'  => $assessment->id,
                    'question_id'    => $questionId,
                    'question_order' => $order + 1,
                    'points'         => $points,
                ]);
            }

            return $assessment;
        });

        return redirect()->route('guru.kelas.detail', $classId)
            ->with('success', 'Latihan "' . $validated['title'] . '" berhasil diterbitkan dengan ' . count($validated['selected_questions']) . ' soal!');
    }

    /** Update pengaturan latihan (kesempatan & tampilkan kunci jawaban) */
    public function updateSettings(Request $request, int $classId, int $assessmentId)
    {
        $teacher = Auth::user();
        $class = Classroom::findOrFail($classId);
        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $assessment = Assessment::where('classroom_id', $classId)->findOrFail($assessmentId);

        $attemptsInput = $request->input('max_attempts');
        $attempts = 0;
        if ($attemptsInput !== null && $attemptsInput !== '' && $attemptsInput !== 'Tidak terbatas') {
            $cleaned = preg_replace('/[^0-9]/', '', (string)$attemptsInput);
            $attempts = $cleaned !== '' ? (int)$cleaned : 0;
        }
        if ($assessment->activity_type === 'quiz') {
            $attempts = 1;
        }

        $assessment->update([
            'max_attempts'         => $attempts,
            'show_correct_answers' => $request->boolean('show_correct_answers', true),
        ]);

        return redirect()->back()->with('success', 'Pengaturan latihan "' . $assessment->title . '" berhasil diperbarui!');
    }
}
