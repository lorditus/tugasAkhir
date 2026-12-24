@extends('layouts.appMurid')

@section('title', $assessment->title . ' - Germ.id')
@section('page-title', !empty($isReview) ? 'Review Hasil Latihan' : 'Pengerjaan Latihan')

@section('content')
@php
    $isReviewMode = !empty($isReview);
    $showKeyAnswers = !empty($showCorrect);
    $studentAnswersMap = $studentAnswers ?? collect();
    $scoreVal = round($attempt?->score ?? 0);
    $attemptWasLate = $isReviewMode
        && $attempt?->submitted_at
        && $assessment->deadline
        && $attempt->submitted_at->gt($assessment->deadline);
@endphp

<div class="murid-dashboard kl-page">

    <a href="{{ route('murid.kelas.kelasDetail', $classId) }}" class="kl-back">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke kelas
    </a>

    <header class="kl-hero">
        <span class="kl-eyebrow">{{ $isReviewMode ? 'REVIEW HASIL PENGERJAAN' : 'AKTIVITAS KHUSUS KELAS' }}</span>
        <div class="kl-hero-main">
            <div>
                <span class="kl-type">{{ ucfirst($assessment->activity_type) }}</span>
                <h2>{{ $assessment->title }}</h2>
                <p>{{ $kelas->name ?? 'Kelas' }}</p>
            </div>
            <div class="kl-hero-icon"><i class="bi {{ $isReviewMode ? 'bi-bar-chart-line icon-theme-brown' : 'bi-pencil-square icon-theme-red' }}"></i></div>
        </div>
        <div class="kl-meta">
            <span><i class="bi bi-person-workspace me-1"></i> {{ $guru }}</span>
            <span><i class="bi bi-card-text me-1"></i> {{ $assessment->assessmentQuestions->count() }} soal</span>
            <span><i class="bi bi-stopwatch me-1"></i> {{ $assessment->duration_minutes ?? 15 }} menit @if(!$isReviewMode) (<span id="klHeroTimer">--:--</span>) @endif</span>
            <span><i class="bi bi-arrow-repeat me-1"></i> {{ $isReviewMode ? 'Selesai (' . ($completedAttempts ?? 1) . 'x percobaan)' : 'Percobaan ke-' . ($attempt->attempt_number ?? 1) }}</span>
            @if ($attemptWasLate)
                <span style="color:#b54708;font-weight:700;"><i class="bi bi-clock-history me-1"></i> Dikerjakan Terlambat</span>
            @endif
        </div>
    </header>

    <div class="kl-layout">
        <main class="kl-main">

            @if(!$isReviewMode)
                <section class="kl-instruction">
                    <span class="kl-instruction-icon"><i class="bi bi-info-circle-fill icon-theme-gold"></i></span>
                    <div>
                        <strong>Instruksi Pengerjaan</strong>
                        @if(!empty($assessment->description))
                            <p>{{ $assessment->description }}</p>
                        @endif
                        <p>
                            Pilih jawaban yang paling tepat untuk setiap soal. Periksa kembali jawaban Anda sebelum mengumpulkan.
                        </p>
                    </div>
                </section>
            @endif

            <form id="klExerciseForm" action="{{ route('murid.kelas.latihan.submit', [$classId, $assessment->id]) }}" method="POST" {{ $isReviewMode ? 'onsubmit=return false;' : '' }}>
                @csrf
                <input type="hidden" name="attempt_id" value="{{ $attempt?->id ?? '' }}">

                @forelse($assessment->assessmentQuestions as $index => $aq)
                    @php
                        $question = $aq->question;
                        $points = (float) ($aq->points ?? $question->points ?? 1);

                        $ansRecord = $isReviewMode ? ($studentAnswersMap->get($question->id) ?? null) : null;
                        $ansText = $ansRecord?->answer_text;
                        $earnedPts = (float) ($ansRecord?->points_earned ?? 0);
                        $isCorrect = $isReviewMode && ($earnedPts >= $points);
                        $isPartial = $isReviewMode && ($earnedPts > 0 && $earnedPts < $points);
                    @endphp

                    <section class="kl-question {{ $isReviewMode ? ($isCorrect ? 'q-card-correct' : ($isPartial ? 'q-card-partial' : 'q-card-wrong')) : '' }}" id="soal-{{ $index + 1 }}" data-question="{{ $index + 1 }}">
                        <div class="kl-question-header">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span class="kl-question-number">Soal {{ $index + 1 }}</span>
                                <span style="font-size: 11px; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                    {{ $question->type_label }}
                                </span>
                                @if($question->hasAudio())
                                    <span style="font-size: 11px; font-weight: 600; color: #591202; background: #fff7d9; padding: 2px 8px; border-radius: 6px; border: 1px solid #f2e29f;">
                                        <i class="bi bi-headphones me-1"></i> Hören
                                    </span>
                                @endif
                                @if($isReviewMode)
                                    @if($isCorrect)
                                        <span class="kl-result-badge badge-correct"><i class="bi bi-check-lg me-1"></i> Benar (+{{ $earnedPts }} poin)</span>
                                    @elseif($isPartial)
                                        <span class="kl-result-badge badge-partial">~ Sebagian (+{{ $earnedPts }} poin)</span>
                                    @else
                                        <span class="kl-result-badge badge-wrong"><i class="bi bi-x-lg me-1"></i> Salah (0 poin)</span>
                                    @endif
                                @endif
                            </div>
                            <span class="kl-question-points">{{ $points }} poin</span>
                        </div>

                        {{-- AUDIO LISTENING PLAYER --}}
                        @if($question->hasAudio())
                            <div class="kl-audio-player-wrapper" style="margin: 12px 0 16px; padding: 12px 16px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 8px;">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #1e293b;">
                                        <i class="bi bi-headphones icon-theme-brown"></i> Audio Soal Listening (Hören)
                                    </span>
                                    <span style="font-size: 11px; color: #475569; background: #e2e8f0; padding: 2px 8px; border-radius: 12px; font-weight: 500;">
                                        Bisa Diputar Ulang
                                    </span>
                                </div>
                                <audio controls preload="metadata" style="width: 100%; height: 40px; border-radius: 6px;">
                                    <source src="{{ $question->audio_url }}" type="audio/mpeg">
                                    Browser Anda tidak mendukung pemutar audio.
                                </audio>
                            </div>
                        @endif

                        <h3>{{ $question->question_text }}</h3>

                        @if($question->isMultipleChoice())
                            @php
                                $isMultipleSelect = $question->isMultipleSelect();
                                $decodedAns = json_decode((string)$ansText, true);
                            @endphp

                            @if($isMultipleSelect && !$isReviewMode)
                                <p style="font-size: 12px; color: #64748b; margin-top: -8px; margin-bottom: 12px;">
                                    <i class="bi bi-info-circle icon-theme-gold me-1"></i> <em>Pilihan Ganda Kompleks: Anda dapat memilih lebih dari satu jawaban.</em>
                                </p>
                            @endif

                            <div class="kl-options">
                                @foreach($question->options as $optIndex => $opt)
                                    @php
                                        if ($isMultipleSelect && is_array($decodedAns)) {
                                            $isStudentPicked = $isReviewMode && in_array((int)$opt->id, array_map('intval', $decodedAns));
                                        } else {
                                            $isStudentPicked = $isReviewMode && ($opt->id == $ansText || trim($opt->option_text) === trim((string)$ansText));
                                        }

                                        $isOptionCorrect = $isMultipleSelect 
                                            ? ((float) $opt->score_percentage > 0)
                                            : ((float) $opt->score_percentage >= 100);

                                        $optReviewClass = '';
                                        if ($isReviewMode) {
                                            if ($isStudentPicked && $isOptionCorrect) {
                                                $optReviewClass = 'opt-correct-picked';
                                            } elseif ($isStudentPicked && !$isOptionCorrect) {
                                                $optReviewClass = 'opt-wrong-picked';
                                            } elseif (!$isStudentPicked && $isOptionCorrect && $showKeyAnswers) {
                                                $optReviewClass = 'opt-key-hint';
                                            }
                                        }
                                    @endphp
                                    <label class="kl-option {{ $optReviewClass }}">
                                        @if($isMultipleSelect)
                                            <input type="checkbox" 
                                                   name="answers[{{ $question->id }}][]" 
                                                   value="{{ $opt->id }}"
                                                   data-question-index="{{ $index + 1 }}"
                                                   {{ $isReviewMode ? 'disabled' : '' }}
                                                   {{ $isStudentPicked ? 'checked' : '' }}>
                                        @else
                                            <input type="radio" 
                                                   name="answers[{{ $question->id }}]" 
                                                   value="{{ $opt->id }}"
                                                   data-question-index="{{ $index + 1 }}"
                                                   {{ $isReviewMode ? 'disabled' : '' }}
                                                   {{ $isStudentPicked ? 'checked' : '' }}>
                                        @endif
                                        <span class="kl-option-letter">{{ chr(65 + $optIndex) }}</span>
                                        <span class="kl-option-text">{{ $opt->option_text }}</span>
                                        @if($isReviewMode && $isStudentPicked)
                                            <span class="kl-picked-tag {{ $isOptionCorrect ? 'tag-correct' : 'tag-wrong' }}">
                                                <i class="bi {{ $isOptionCorrect ? 'bi-check-lg' : 'bi-x-lg' }} me-1"></i>{{ $isOptionCorrect ? 'Jawaban Kamu (Benar)' : 'Jawaban Kamu (Salah)' }}
                                            </span>
                                        @endif
                                    </label>
                                @endforeach
                            </div>

                            @if($isReviewMode && $showKeyAnswers)
                                @if($isMultipleSelect)
                                    @php
                                        $correctOpts = $question->options->where('score_percentage', '>', 0);
                                        $correctList = $correctOpts->map(function($o) use ($question) {
                                            $cIdx = $question->options->search(fn($x) => $x->id === $o->id);
                                            $letter = $cIdx !== false ? chr(65 + $cIdx) . '. ' : '';
                                            return $letter . $o->option_text;
                                        })->join(', ');
                                    @endphp
                                    <div class="kl-correct-answer-banner">
                                        <div class="ca-content">
                                            <strong>Kunci jawaban benar:</strong>
                                            <span>{{ $correctList ?: '—' }}</span>
                                        </div>
                                    </div>
                                @else
                                    @php
                                        $correctOpt = $question->options->firstWhere('score_percentage', '>=', 100);
                                        $correctLetter = '';
                                        if ($correctOpt) {
                                            $cIdx = $question->options->search(fn($o) => $o->id === $correctOpt->id);
                                            $correctLetter = $cIdx !== false ? chr(65 + $cIdx) . '. ' : '';
                                        }
                                    @endphp
                                    <div class="kl-correct-answer-banner">
                                        <div class="ca-content">
                                            <strong>Jawaban benar:</strong>
                                            <span>{{ $correctOpt ? ($correctLetter . $correctOpt->option_text) : '—' }}</span>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @else
                            <div class="kl-short-answer-box">
                                <label for="answer_{{ $question->id }}" class="kl-input-label">
                                    {{ $isReviewMode ? 'Jawaban Kamu:' : 'Ketik Jawaban Singkat:' }}
                                </label>
                                <input type="text" 
                                       id="answer_{{ $question->id }}"
                                       name="answers[{{ $question->id }}]" 
                                       class="kl-input-text {{ $isReviewMode ? ($isCorrect ? 'input-correct' : ($isPartial ? 'input-partial' : 'input-wrong')) : '' }}" 
                                       placeholder="{{ $isReviewMode ? '(Tidak dijawab)' : 'Tuliskan jawaban Anda di sini...' }}"
                                       value="{{ $isReviewMode ? ($ansText ?? '') : '' }}"
                                       {{ $isReviewMode ? 'disabled' : '' }}
                                       data-question-index="{{ $index + 1 }}">
                            </div>

                            @if($isReviewMode && $showKeyAnswers)
                                @php
                                    $correctAnswersStr = $question->answers->map(function($a) {
                                        $pct = (float)$a->score_percentage;
                                        return $a->answer_text . ($pct < 100 ? " ({$pct}%)" : "");
                                    })->join(' / ');
                                @endphp
                                <div class="kl-correct-answer-banner">
                                    <div class="ca-content">
                                        <strong>Jawaban benar:</strong>
                                        <span>{{ $correctAnswersStr ?: '—' }}</span>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </section>
                @empty
                    <div class="kl-empty-notice">
                        <p>Belum ada soal yang ditambahkan pada aktivitas ini.</p>
                    </div>
                @endforelse

                @if(!$isReviewMode)
                    @if($assessment->assessmentQuestions->count() > 0)
                        <div class="kl-submit-area">
                            <div>
                                <strong id="klAnsweredCount">0 dari {{ $assessment->assessmentQuestions->count() }} soal dijawab</strong>
                                <span>Pastikan semua jawaban sudah diperiksa sebelum submit.</span>
                            </div>

                            <button type="submit" class="kl-submit-button">
                                Kumpulkan Jawaban →
                            </button>
                        </div>
                    @endif
                @else
                    <div class="kl-review-bottom-bar">
                        <div>
                            <strong>Pengerjaan Telah Selesai</strong>
                            <span>Skor akhir Anda: {{ $scoreVal }} / 100</span>
                        </div>
                        <a href="{{ route('murid.kelas.kelasDetail', $classId) }}" class="kl-btn-back-kelas btn btn-dark text-center">
                            ← Kembali ke Halaman Kelas
                        </a>
                    </div>
                @endif
            </form>
        </main>

        <aside class="kl-sidebar">
            <section class="kl-side-card">
                @if(!$isReviewMode)
                    <div id="klTimerBox" style="display:flex;align-items:center;justify-content:space-between;background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:8px 12px;border-radius:10px;margin-bottom:14px;font-size:12.5px;">
                        <span style="display:flex;align-items:center;gap:6px;font-weight:600;">⏱ Sisa Waktu</span>
                        <strong id="klTimerDisplay" style="font-variant-numeric:tabular-nums;font-size:14px;letter-spacing:0.5px;">--:--</strong>
                    </div>
                @endif

                <span class="kl-eyebrow">{{ $isReviewMode ? 'HASIL EVALUASI' : 'PROGRES PENGERJAAN' }}</span>
                <h3>{{ $isReviewMode ? 'Skor Akhir Kamu' : 'Jawaban Kamu' }}</h3>

                <div class="kl-progress-track">
                    <span id="klProgressBar" style="width: {{ $isReviewMode ? $scoreVal : 0 }}%"></span>
                </div>

                <strong id="klProgressLabel">{{ $isReviewMode ? $scoreVal . ' / 100' : '0%' }}</strong>

                <p>
                    {{ $isReviewMode ? 'Review setiap nomor soal untuk mengevaluasi hasil pengerjaan materi kamu.' : 'Jawab setiap soal untuk menyelesaikan aktivitas ini dengan maksimal.' }}
                </p>

                <div class="kl-side-divider"></div>

                <div class="kl-side-stat">
                    <span>Total Soal</span>
                    <strong>{{ $assessment->assessmentQuestions->count() }}</strong>
                </div>

                <div class="kl-side-stat">
                    <span>Nilai Maksimal</span>
                    <strong>{{ (float) $assessment->assessmentQuestions->sum(fn($aq) => $aq->points ?? $aq->question->points ?? 1) }} poin</strong>
                </div>

                <div class="kl-side-stat">
                    <span>Kesempatan</span>
                    <strong>
                        @if($isReviewMode)
                            {{ $completedAttempts ?? 1 }} / {{ $assessment->max_attempts }} kali (Selesai)
                        @else
                            {{ $assessment->max_attempts > 0 ? $assessment->max_attempts . 'x' : 'Bisa diulang' }}
                        @endif
                    </strong>
                </div>
            </section>

            @if($assessment->assessmentQuestions->count() > 0)
                <section class="kl-side-card">
                    <span class="kl-eyebrow">NAVIGASI SOAL</span>
                    <h3>Daftar Nomor</h3>
                    <div class="kl-nav-grid">
                        @foreach($assessment->assessmentQuestions as $idx => $aq)
                            @php
                                $navClass = '';
                                if ($isReviewMode) {
                                    $stRec = $studentAnswersMap->get($aq->question_id);
                                    $ePts = (float)($stRec?->points_earned ?? 0);
                                    $qPts = (float)($aq->points ?? $aq->question->points ?? 1);
                                    if ($ePts >= $qPts) {
                                        $navClass = 'is-answered-correct';
                                    } elseif ($ePts > 0) {
                                        $navClass = 'is-answered-partial';
                                    } else {
                                        $navClass = 'is-answered-wrong';
                                    }
                                }
                            @endphp
                            <a href="#soal-{{ $idx + 1 }}" class="kl-nav-num {{ $navClass }}" id="nav-num-{{ $idx + 1 }}">
                                {{ $idx + 1 }}
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="kl-side-card kl-help-card">
                <span class="kl-help-icon">💡</span>
                <h3>Butuh bantuan?</h3>
                <p>
                    Kamu bisa kembali ke kelas untuk membaca materi atau melihat petunjuk pembelajaran.
                </p>
                <a href="{{ route('murid.kelas.kelasDetail', $classId) }}">
                    Kembali ke menu kelas →
                </a>
            </section>
        </aside>
    </div>
</div>

<style>
/* Notice Banner Review */
.kl-review-notice-banner {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px 20px;
    margin-bottom: 24px;
    background: #f0f7ff;
    border: 1.5px solid #bfdbfe;
    border-radius: 12px;
}
.kl-rnb-icon {
    font-size: 24px;
    line-height: 1;
}
.kl-rnb-body {
    flex: 1;
}
.kl-rnb-top {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 4px;
}
.kl-rnb-top h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #1e3a8a;
}
.kl-rnb-score {
    padding: 3px 10px;
    background: #2563eb;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    border-radius: 20px;
}
.kl-rnb-body p {
    margin: 0;
    font-size: 13px;
    color: #3b82f6;
    line-height: 1.5;
}

/* Question Review Badges */
.kl-result-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 6px;
}
.badge-correct {
    background: #dcfce7;
    color: #15803d;
}
.badge-wrong {
    background: #fee2e2;
    color: #b91c1c;
}
.badge-partial {
    background: #fef9c3;
    color: #854d0e;
}

/* Option Styles in Review */
.opt-correct-picked {
    border-color: #22c55e !important;
    background: #f0fdf4 !important;
}
.opt-wrong-picked {
    border-color: #ef4444 !important;
    background: #fef2f2 !important;
}
.opt-key-hint {
    border: 1.5px dashed #22c55e !important;
    background: #f8fafc !important;
}
.kl-picked-tag {
    margin-left: auto;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
}
.tag-correct {
    background: #22c55e;
    color: #fff;
}
.tag-wrong {
    background: #ef4444;
    color: #fff;
}

/* Correct Answer Banner */
.kl-correct-answer-banner {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 14px;
    padding: 12px 16px;
    background: #f0fdf4;
    border: 1.5px solid #86efac;
    border-radius: 9px;
    color: #166534;
}
.ca-icon {
    font-size: 20px;
    flex-shrink: 0;
}
.ca-content {
    font-size: 13.5px;
    line-height: 1.4;
}
.ca-content strong {
    color: #14532d;
    margin-right: 4px;
}

/* Short answer inputs in review */
.input-correct {
    border-color: #22c55e !important;
    background: #f0fdf4 !important;
    color: #15803d !important;
    font-weight: 600;
}
.input-wrong {
    border-color: #ef4444 !important;
    background: #fef2f2 !important;
    color: #b91c1c !important;
    font-weight: 600;
}
.input-partial {
    border-color: #eab308 !important;
    background: #fefce8 !important;
    color: #854d0e !important;
    font-weight: 600;
}

/* Bottom review bar */
.kl-review-bottom-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 24px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    margin-top: 24px;
}
.kl-review-bottom-bar strong {
    display: block;
    font-size: 15px;
    color: #111827;
}
.kl-review-bottom-bar span {
    display: block;
    font-size: 13px;
    color: #6b7280;
    margin-top: 2px;
}
.kl-btn-back-kelas {
    display: inline-flex;
    align-items: center;
    padding: 11px 20px;
    background: #1a1617;
    color: #fff;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 600;
    border-radius: 8px;
    transition: background 0.2s;
}
.kl-btn-back-kelas:hover {
    background: #2d2627;
    color: #fff;
}

@media (max-width: 575.98px) {
    .kl-review-bottom-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        padding: 16px;
    }

    .kl-review-bottom-bar > div {
        min-width: 0;
    }

    .kl-review-bottom-bar strong {
        font-size: 15px;
        line-height: 1.4;
    }

    .kl-review-bottom-bar span {
        overflow-wrap: anywhere;
        line-height: 1.5;
    }

    .kl-btn-back-kelas {
        width: 100%;
        min-height: 46px;
        justify-content: center;
        box-sizing: border-box;
        padding: 11px 14px;
        line-height: 1.4;
        white-space: normal;
    }
}

/* Navigasi nomor */
.kl-nav-num.is-answered-correct {
    background: #dcfce7 !important;
    border-color: #22c55e !important;
    color: #15803d !important;
}
.kl-nav-num.is-answered-wrong {
    background: #fee2e2 !important;
    border-color: #ef4444 !important;
    color: #b91c1c !important;
}
.kl-nav-num.is-answered-partial {
    background: #fef9c3 !important;
    border-color: #eab308 !important;
    color: #854d0e !important;
}

.kl-short-answer-box {
    margin-top: 14px;
}
.kl-input-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #625b54;
    margin-bottom: 6px;
}
.kl-input-text {
    width: 100%;
    padding: 12px 14px;
    font-size: 13.5px;
    border: 1px solid #dadce0;
    border-radius: 8px;
    background: #fff;
    outline: none;
    box-sizing: border-box;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.kl-input-text:focus {
    border-color: #f2bd1d;
    box-shadow: 0 0 0 3px rgba(242, 189, 29, 0.2);
}
.kl-nav-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 8px;
    margin-top: 12px;
}
.kl-nav-num {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 36px;
    border: 1px solid #e0dbd1;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #4b443b;
    text-decoration: none;
    background: #fbf9f5;
    transition: all 0.15s ease;
}
.kl-nav-num:hover {
    border-color: #f2bd1d;
    background: #fff;
}
.kl-nav-num.is-answered {
    background: #e6f4ea;
    border-color: #34a853;
    color: #137333;
}
.kl-empty-notice {
    padding: 24px;
    background: #fff;
    border: 1px solid #dadce0;
    border-radius: 10px;
    text-align: center;
    color: #5f6368;
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isReview = {{ $isReviewMode ? 'true' : 'false' }};
    if (isReview) return; // Mode review: tidak memerlukan validasi form atau auto-hitung progres

    const form = document.getElementById('klExerciseForm');
    if (!form) return;

    const questions = Array.from(document.querySelectorAll('.kl-question'));
    const countLabel = document.getElementById('klAnsweredCount');
    const progressBar = document.getElementById('klProgressBar');
    const progressLabel = document.getElementById('klProgressLabel');

    function updateProgress() {
        let answered = 0;

        questions.forEach(function(question) {
            const index = question.dataset.question;
            const navBtn = document.getElementById('nav-num-' + index);

            const hasChoice = question.querySelector('input[type="radio"]:checked, input[type="checkbox"]:checked');
            const textInput = question.querySelector('input[type="text"]');
            const hasText = textInput && textInput.value.trim().length > 0;

            if (hasChoice || hasText) {
                answered++;
                if (navBtn) navBtn.classList.add('is-answered');
            } else {
                if (navBtn) navBtn.classList.remove('is-answered');
            }
        });

        const total = questions.length;
        const percent = total > 0 ? Math.round((answered / total) * 100) : 0;

        if (countLabel) {
            countLabel.textContent = answered + ' dari ' + total + ' soal dijawab';
        }
        if (progressBar) {
            progressBar.style.width = percent + '%';
        }
        if (progressLabel) {
            progressLabel.textContent = percent + '%';
        }
    }

    form.addEventListener('change', updateProgress);
    form.addEventListener('input', updateProgress);

    let isAutoSubmitting = false;

    form.addEventListener('submit', function(event) {
        if (isAutoSubmitting) {
            return;
        }

        let unansweredCount = 0;

        questions.forEach(function(question) {
            const hasChoice = question.querySelector('input[type="radio"]:checked, input[type="checkbox"]:checked');
            const textInput = question.querySelector('input[type="text"]');
            const hasText = textInput && textInput.value.trim().length > 0;

            if (!hasChoice && !hasText) {
                unansweredCount++;
            }
        });

        if (unansweredCount > 0) {
            const confirmSubmit = confirm('Masih ada ' + unansweredCount + ' soal yang belum dijawab. Apakah Anda yakin ingin mengumpulkan sekarang?');
            if (!confirmSubmit) {
                event.preventDefault();
                for (let q of questions) {
                    const hasChoice = q.querySelector('input[type="radio"]:checked, input[type="checkbox"]:checked');
                    const textInput = q.querySelector('input[type="text"]');
                    const hasText = textInput && textInput.value.trim().length > 0;
                    if (!hasChoice && !hasText) {
                        q.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        break;
                    }
                }
            }
        }
    });

    // Countdown Timer & Auto-Submit saat waktu habis
    let remainingSeconds = {{ (int) ($remainingSeconds ?? (($assessment->duration_minutes ?? 15) * 60)) }};
    const timerBox = document.getElementById('klTimerBox');
    const timerDisplay = document.getElementById('klTimerDisplay');
    const heroTimer = document.getElementById('klHeroTimer');

    function formatTimer(sec) {
        const s = Math.max(0, Math.floor(sec));
        const hrs = Math.floor(s / 3600);
        const mins = Math.floor((s % 3600) / 60);
        const secs = s % 60;
        const pad = n => String(n).padStart(2, '0');
        return hrs > 0 ? `${pad(hrs)}:${pad(mins)}:${pad(secs)}` : `${pad(mins)}:${pad(secs)}`;
    }

    function renderTimer() {
        const formatted = formatTimer(remainingSeconds);
        if (timerDisplay) timerDisplay.textContent = formatted;
        if (heroTimer) heroTimer.textContent = formatted;

        if (timerBox && remainingSeconds <= 60) {
            timerBox.style.background = '#fef2f2';
            timerBox.style.borderColor = '#fecaca';
            timerBox.style.color = '#dc2626';
        }
    }

    function triggerAutoSubmit() {
        if (isAutoSubmitting) return;
        isAutoSubmitting = true;
        if (timerDisplay) timerDisplay.textContent = '00:00';
        if (heroTimer) heroTimer.textContent = '00:00';
        form.submit();
    }

    renderTimer();

    if (remainingSeconds <= 0) {
        triggerAutoSubmit();
    } else {
        const timerInterval = setInterval(function() {
            remainingSeconds -= 1;
            renderTimer();

            if (remainingSeconds <= 0) {
                clearInterval(timerInterval);
                triggerAutoSubmit();
            }
        }, 1000);
    }

    updateProgress();
});
</script>
@endpush
