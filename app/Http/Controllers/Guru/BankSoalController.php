<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuestionAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BankSoalController extends Controller
{
    /** Daftar semua bank soal milik guru */
    public function index()
    {
        $teacher = Auth::user();

        $banks = QuestionBank::where('created_by', $teacher->id)
            ->withCount('questions')
            ->latest()
            ->get();

        return view('guru.soal.index', [
            'banks' => $banks,
        ]);
    }

    /** Detail bank soal beserta semua soalnya */
    public function show(int $id)
    {
        $teacher = Auth::user();

        $bank = QuestionBank::where('created_by', $teacher->id)
            ->with(['questions.options', 'questions.answers'])
            ->findOrFail($id);

        return view('guru.soal.soalDetail', [
            'bank' => $bank,
        ]);
    }

    /** Form buat bank soal / soal baru */
    public function create(Request $request)
    {
        $teacher = Auth::user();
        $bankId = $request->query('bank_id');
        $selectedBank = null;

        if ($bankId) {
            $selectedBank = QuestionBank::where('created_by', $teacher->id)
                ->with(['questions.options', 'questions.answers'])
                ->find($bankId);
        }

        $banks = QuestionBank::where('created_by', $teacher->id)->get();

        return view('guru.soal.buatSoal', [
            'banks'        => $banks,
            'selectedBank' => $selectedBank,
        ]);
    }

    /** Simpan bank soal baru (atau update bank soal & tambah soal) */
    public function store(Request $request)
    {
        $teacher = Auth::user();

        $validated = $request->validate([
            // Bank soal
            'bank_id'          => ['nullable'],
            'bank_name'        => ['required_without:bank_id', 'nullable', 'string', 'max:255'],
            'bank_description' => ['nullable', 'string'],

            // Array banyak soal (dari builder)
            'questions'              => ['nullable', 'array'],
            'questions.*.audio_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:20480'],

            // Fallback: 1 soal langsung
            'question_type'    => ['nullable', 'in:multiple_choice,short_answer,multiple_select'],
            'question_text'    => ['nullable', 'string'],
            'options'          => ['nullable', 'array'],
            'answer_text'      => ['nullable', 'string'],
        ], [
            'bank_name.required_without'   => 'Judul bank soal wajib diisi.',
            'questions.*.audio_file.mimes' => 'Format file audio harus berupa MP3, WAV, OGG, M4A, atau AAC.',
            'questions.*.audio_file.max'   => 'Ukuran file audio maksimal 20MB.',
        ]);

        $bank = DB::transaction(function () use ($request, $validated, $teacher) {
            $existingDbQuestionIds = [];

            // 1. Dapatkan atau buat Bank Soal
            if (!empty($validated['bank_id'])) {
                $bank = QuestionBank::where('created_by', $teacher->id)
                    ->findOrFail($validated['bank_id']);

                $bank->update([
                    'name'        => $validated['bank_name'] ?? $bank->name,
                    'description' => $validated['bank_description'] ?? $bank->description,
                ]);

                $existingDbQuestionIds = $bank->questions()->pluck('id')->toArray();
            } else {
                $bank = QuestionBank::create([
                    'created_by'  => $teacher->id,
                    'name'        => $validated['bank_name'] ?? $request->input('title', 'Bank Soal Baru'),
                    'description' => $validated['bank_description'] ?? $request->input('description', null),
                ]);
            }

            $processedQuestionIds = [];

            // 2. Simpan jika ada array questions[] (dari builder)
            // PENTING: Gunakan $request->input('questions') bukan $validated['questions']
            // karena Laravel's validate() hanya menyimpan field yang explicitly declared.
            // Field seperti question_text, options, answers di-strip karena tidak ada di rules.
            $rawQuestions = $request->input('questions', []);
            if (!empty($rawQuestions) && is_array($rawQuestions)) {
                foreach ($rawQuestions as $qIndex => $qData) {
                    $qText = trim($qData['question_text'] ?? $qData['text'] ?? '');
                    if ($qText === '') continue;

                    $rawType = $qData['question_type'] ?? 'multiple_choice';
                    if ($rawType === 'multiple_select') {
                        $qType = 'multiple_choice';
                        $selectionMode = 'multiple';
                    } elseif ($rawType === 'short_answer') {
                        $qType = 'short_answer';
                        $selectionMode = 'single';
                    } else {
                        $qType = 'multiple_choice';
                        $selectionMode = ($qData['selection_mode'] ?? 'single') === 'multiple' ? 'multiple' : 'single';
                    }

                    $qId = !empty($qData['id']) ? (int) $qData['id'] : null;

                    // Handle audio upload / removal
                    $newAudio = $request->file("questions.{$qIndex}.audio_file");
                    $removeAudio = !empty($qData['remove_audio']);

                    if ($qId && in_array($qId, $existingDbQuestionIds)) {
                        $question = Question::find($qId);
                        $audioPath = $question->audio_path;

                        if ($newAudio) {
                            if ($audioPath && Storage::disk('public')->exists($audioPath)) {
                                Storage::disk('public')->delete($audioPath);
                            }
                            $audioPath = $newAudio->store('question_audios', 'public');
                        } elseif ($removeAudio) {
                            if ($audioPath && Storage::disk('public')->exists($audioPath)) {
                                Storage::disk('public')->delete($audioPath);
                            }
                            $audioPath = null;
                        }

                        $question->update([
                            'question_type'  => $qType,
                            'selection_mode' => $selectionMode,
                            'question_text'  => $qText,
                            'audio_path'     => $audioPath,
                        ]);
                        $question->options()->delete();
                        $question->answers()->delete();
                        $processedQuestionIds[] = $qId;
                    } else {
                        $audioPath = null;
                        if ($newAudio) {
                            $audioPath = $newAudio->store('question_audios', 'public');
                        }

                        $question = Question::create([
                            'question_bank_id' => $bank->id,
                            'question_type'    => $qType,
                            'selection_mode'   => $selectionMode,
                            'question_text'    => $qText,
                            'audio_path'       => $audioPath,
                        ]);
                        $processedQuestionIds[] = $question->id;
                    }

                    if ($qType === 'multiple_choice' && !empty($qData['options'])) {
                        foreach ($qData['options'] as $order => $opt) {
                            $optText = trim($opt['text'] ?? '');
                            if ($optText === '') continue;

                            $score = 0.00;
                            if (isset($opt['score_percentage']) && $opt['score_percentage'] !== '') {
                                $score = (float) $opt['score_percentage'];
                            } elseif (!empty($opt['is_correct'])) {
                                $score = 100.00;
                            }

                            QuestionOption::create([
                                'question_id'      => $question->id,
                                'option_text'      => $optText,
                                'option_order'     => (int) $order,
                                'score_percentage' => $score,
                            ]);
                        }
                    } elseif ($qType === 'short_answer') {
                        // Dukung multiple alternative answers atau single answer
                        if (!empty($qData['answers']) && is_array($qData['answers'])) {
                            foreach ($qData['answers'] as $ans) {
                                $ansText = trim($ans['text'] ?? '');
                                if ($ansText === '') continue;
                                $ansScore = isset($ans['score_percentage']) && $ans['score_percentage'] !== ''
                                    ? (float) $ans['score_percentage']
                                    : 100.00;

                                QuestionAnswer::create([
                                    'question_id'      => $question->id,
                                    'answer_text'      => $ansText,
                                    'score_percentage' => $ansScore,
                                ]);
                            }
                        } elseif (!empty($qData['answer_text'])) {
                            QuestionAnswer::create([
                                'question_id'      => $question->id,
                                'answer_text'      => trim($qData['answer_text']),
                                'score_percentage' => 100.00,
                            ]);
                        }
                    }
                }
            }

            // Hapus soal yang dihapus oleh guru dari builder
            if (!empty($validated['bank_id'] ?? $request->input('bank_id')) && !empty($existingDbQuestionIds)) {
                $deletedQuestionIds = array_diff($existingDbQuestionIds, $processedQuestionIds);
                if (!empty($deletedQuestionIds)) {
                    $deletedQuestions = Question::whereIn('id', $deletedQuestionIds)->get();
                    foreach ($deletedQuestions as $delQ) {
                        if ($delQ->audio_path && Storage::disk('public')->exists($delQ->audio_path)) {
                            Storage::disk('public')->delete($delQ->audio_path);
                        }
                        $delQ->delete();
                    }
                }
            }

            // Otomatis sinkronkan soal baru ke latihan-latihan kelas yang menggunakan bank soal ini
            $bankQuestionIds = Question::where('question_bank_id', $bank->id)->pluck('id');
            $relatedAssessmentIds = \App\Models\AssessmentQuestion::whereIn('question_id', $bankQuestionIds)
                ->pluck('assessment_id')
                ->unique();

            foreach ($relatedAssessmentIds as $assId) {
                $existingAssQids = \App\Models\AssessmentQuestion::where('assessment_id', $assId)
                    ->pluck('question_id')
                    ->toArray();

                $missingQuestions = Question::where('question_bank_id', $bank->id)
                    ->whereNotIn('id', $existingAssQids)
                    ->get();

                $maxOrder = \App\Models\AssessmentQuestion::where('assessment_id', $assId)->max('question_order') ?? 0;

                foreach ($missingQuestions as $mq) {
                    $maxOrder++;
                    \App\Models\AssessmentQuestion::firstOrCreate([
                        'assessment_id'  => $assId,
                        'question_id'    => $mq->id,
                    ], [
                        'question_order' => $maxOrder,
                        'points'         => 10.00,
                    ]);
                }

                $assessmentModel = \App\Models\Assessment::find($assId);
                if ($assessmentModel) {
                    $assessmentModel->total_points = $assessmentModel->assessmentQuestions()->sum('points');
                    $assessmentModel->save();
                }
            }

            return $bank;
        });

        return redirect()->route('guru.soal.detail', $bank->id)
            ->with('success', 'Bank soal "' . $bank->name . '" berhasil disimpan!');
    }

    /** Hapus satu soal dari bank soal */
    public function destroyQuestion(int $bankId, int $questionId)
    {
        $teacher = Auth::user();

        $bank = QuestionBank::where('created_by', $teacher->id)->findOrFail($bankId);
        $question = $bank->questions()->findOrFail($questionId);

        if ($question->audio_path && Storage::disk('public')->exists($question->audio_path)) {
            Storage::disk('public')->delete($question->audio_path);
        }

        $question->options()->delete();
        $question->answers()->delete();
        $question->delete();

        return redirect()->route('guru.soal.detail', $bankId)
            ->with('success', 'Soal berhasil dihapus.');
    }
}
