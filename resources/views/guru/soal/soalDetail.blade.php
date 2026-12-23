@extends('layouts.app')

@section('title', $bank['title'])

@section('page-title', 'Detail Bank Soal')

@section('content')

    {{-- ==========================================
         HEADER
    =========================================== --}}

    <section class="question-detail-header">

        <div>

            <a href="{{ route('guru.soal.index') }}" class="back-link">
                ← Kembali ke Bank Soal
            </a>

            <span class="section-label">
                {{ $bank['category'] }}
            </span>

            <h2>
                {{ $bank['title'] }}
            </h2>

            <p>
                {{ $bank['description'] }}
            </p>

        </div>


        <div class="question-detail-actions">
            <a href="{{ route('guru.soal.buat', ['bank_id' => $bank['id'] ?? $bank->id, 'action' => 'add']) }}" class="primary-button">
                + Tambah Soal
            </a>
        </div>

    </section>


    {{-- ==========================================
         BANK SOAL INFO
    =========================================== --}}

    <section class="question-detail-info">

        <div class="question-info-item">

            <span>
                Jumlah Soal
            </span>

            <strong>
                {{ $bank['total_questions'] ?? count($bank['questions'] ?? []) }}
            </strong>

        </div>


        <div class="question-info-item">

            <span>
                Jenis Soal
            </span>

            <strong>
                {{ $bank['types'] ?? 'Pilihan Ganda & Jawaban Singkat' }}
            </strong>

        </div>


        <div class="question-info-item">

            <span>
                Penggunaan
            </span>

            <strong>
                {{ $bank['used'] }}
            </strong>

        </div>

    </section>


    {{-- ==========================================
         DAFTAR SOAL
    =========================================== --}}

    <section class="question-detail-section">

        <div class="question-detail-section-header">

            <div>

                <span class="section-label">
                    DAFTAR SOAL
                </span>

                <h3>
                    Soal dalam Bank Soal
                </h3>

                <p>
                    Kelola soal yang terdapat dalam bank soal ini.
                </p>

            </div>

            <span class="question-count">
                {{ count($bank['questions'] ?? []) }} Soal Ditampilkan
            </span>

        </div>


        <div class="question-detail-list">

            @forelse (($bank['questions'] ?? []) as $index => $q)
                <article class="detail-question-card">

                    <div class="detail-question-top">

                        <div class="detail-question-number">
                            Soal {{ $q['no'] ?? ($index + 1) }}
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px;">
                            @if (!empty($q['audio_path']) || (is_object($q) && $q->hasAudio()))
                                <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 11.5px; font-weight: 600; color: #591202; background: #fff7d9; padding: 3px 8px; border-radius: 6px; border: 1px solid #f2e29f;">
                                    <i class="bi bi-headphones"></i> Hören (Listening)
                                </span>
                            @endif
                            <div class="question-type">
                                {{ $q['type_label'] ?? ($q['type'] === 'short_answer' ? 'Jawaban Singkat' : 'Pilihan Ganda') }}
                            </div>
                        </div>

                    </div>


                    <h4>
                        {{ $q['question'] }}
                    </h4>


                    @php
                        $audioUrl = is_object($q) ? $q->audio_url : (!empty($q['audio_path']) ? asset('storage/' . $q['audio_path']) : null);
                    @endphp

                    @if ($audioUrl)
                        <div style="margin: 12px 0 16px; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                                <span style="font-size: 12px; font-weight: 600; color: #334155; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="bi bi-headphones icon-theme-brown"></i> Audio Listening (Hören)
                                </span>
                                <span style="font-size: 11px; color: #64748b; background: #e2e8f0; padding: 2px 8px; border-radius: 10px;">Dapat diputar ulang</span>
                            </div>
                            <audio controls preload="metadata" style="width: 100%; height: 36px;">
                                <source src="{{ $audioUrl }}" type="audio/mpeg">
                                Browser Anda tidak mendukung pemutar audio.
                            </audio>
                        </div>
                    @endif


                    @if (!empty($q['description']))
                        <p class="detail-question-description">
                            {{ $q['description'] }}
                        </p>
                    @endif


                    @if (($q['type'] ?? 'multiple_choice') === 'multiple_choice' && !empty($q['options']))
                        <div class="detail-answer-list">
                            @foreach ($q['options'] as $opt)
                                @php
                                    $pct = $opt['percentage'] ?? (!empty($opt['correct']) ? 100 : 0);
                                @endphp
                                <div class="detail-answer" style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <span class="answer-letter">
                                            {{ $opt['letter'] }}
                                        </span>

                                        <span>
                                            {{ $opt['text'] }}
                                        </span>
                                    </div>

                                    <div>
                                        @if ($pct == 100)
                                            <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 12px; font-weight: 700; color: #15803d; background: #dcfce7; padding: 4px 10px; border-radius: 6px; border: 1px solid #bbf7d0;">
                                                100% Poin <i class="bi bi-check-lg ms-1"></i>
                                            </span>
                                        @elseif ($pct > 0)
                                            <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 12px; font-weight: 700; color: #b45309; background: #fef3c7; padding: 4px 10px; border-radius: 6px; border: 1px solid #fde68a;">
                                                {{ $pct }}% Poin (Parsial)
                                            </span>
                                        @else
                                            <span style="font-size: 12px; font-weight: 500; color: #6b7280; background: #f3f4f6; padding: 4px 8px; border-radius: 6px;">
                                                0% Poin
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif (($q['type'] ?? '') === 'short_answer')
                        <div class="detail-short-answer">
                            <span>
                                Contoh jawaban:
                            </span>

                            <strong>
                                {{ $q['example_answer'] ?? '-' }}
                            </strong>

                            <em>
                                {{ $q['points'] ?? 100 }} poin
                            </em>
                        </div>
                    @endif


                    <div class="detail-question-footer">

                        <span>
                            {{ $q['category'] ?? $bank['category'] }}
                        </span>

                        <div style="display: flex; align-items: center; gap: 14px;">

                            <a href="{{ route('guru.soal.buat', ['bank_id' => $bank['id'] ?? $bank->id, 'soal' => $index + 1, 'question_id' => $q['id'] ?? $q->id]) }}#soal-{{ $index + 1 }}" class="edit-question-link">
                                Edit
                            </a>

                            <form action="{{ route('guru.soal.question.destroy', ['bankId' => $bank['id'] ?? $bank->id, 'questionId' => $q['id'] ?? $q->id]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal ini?')" style="display: inline; margin: 0; padding: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-question-button">
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </div>

                </article>
            @empty
                <div class="empty-question-state" style="padding: 40px; text-align: center;">
                    <h4>Belum ada soal pada bank soal ini</h4>
                    <p>Klik tombol Tambah Soal untuk menambahkan soal baru.</p>
                </div>
            @endforelse

        </div>

    </section>

<style>
.edit-question-link {
    color: #333;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: color 0.15s ease;
}
.edit-question-link:hover {
    color: #9a861f;
}
</style>
@endsection
