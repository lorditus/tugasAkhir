@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $guruUser = auth()->user();
        $guruName = $guruUser?->teacherProfile?->full_name ?: ($guruUser?->username ?? 'Guru');
    @endphp

    {{-- PANEL GURU (WELCOME CARD) --}}
    <section class="card border rounded-4 shadow-sm mb-4"
        style="background: #FFFFFF; border-color: #E8E3DC !important; border-left: 5px solid #F2BD1D !important;">
        <div class="card-body p-4 p-md-5">
            <span class="d-inline-block fw-bold text-uppercase mb-2"
                style="font-size: 11px; letter-spacing: 1.4px; color: #A62103;">
                PANEL GURU
            </span>

            <h2 class="fw-bold mb-2" style="font-size: 28px; color: #0D090B;">
                Selamat Datang {{ $guruName }}!
            </h2>

            <p class="mb-4" style="font-size: 14px; color: #777777; max-width: 600px;">
                Kelola kelas, materi pembelajaran, latihan, dan pantau progres peserta didik bahasa Jerman dalam satu tempat.
            </p>

            <a href="{{ route('guru.kelas.index') }}" class="btn px-4 py-2 fw-bold rounded-3"
                style="background: #0D090B; color: #F2BD1D; border: 1px solid #0D090B;">
                <i class="bi bi-journal-bookmark me-1"></i> Lihat Kelas
            </a>
        </div>
    </section>

    {{-- TRANSLATE & TTS SECTION (MENGIKUTI VOCABULARY) --}}
    <section class="tts-section">
        <div class="tts-card card border-0 shadow-sm p-4">
            <div class="tts-content">
                <h2>TRANSLATE</h2>

                <p>
                    Masukkan kalimat dalam bahasa Indonesia,
                    kemudian terjemahkan dan dengarkan pengucapannya
                    dalam bahasa Jerman.
                </p>
            </div>

            <div class="tts-controls row g-3 align-items-end">
                <div class="tts-input-wrapper col-12 col-lg">
                    <label class="form-label" for="ttsIndonesian">Bahasa Indonesia</label>
                    <input class="form-control" type="text" id="ttsIndonesian" placeholder="Contoh: Selamat pagi, apa kabar?">
                </div>

                <div class="col-12 col-lg-auto d-flex align-items-center gap-2">
                    <button type="button" id="translateSpeakButton" class="tts-button btn btn-warning flex-grow-1 flex-lg-grow-0"
                        aria-label="Terjemahkan ke bahasa Jerman" title="Terjemahkan">
                        <svg viewBox="0 0 24 24" aria-hidden="true" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2">
                            <path d="M5 12h14"></path>
                            <path d="m13 6 6 6-6 6"></path>
                        </svg>
                    </button>

                    <button type="button" id="replayGermanButton" class="tts-button tts-replay-button btn btn-warning flex-grow-1 flex-lg-grow-0"
                        aria-label="Putar ulang suara bahasa Jerman" title="Putar ulang suara" disabled>
                        <svg viewBox="0 0 24 24" aria-hidden="true" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2">
                            <path d="M11 5 6 9H3v6h3l5 4V5z"></path>
                            <path d="M15.5 8.5a5 5 0 0 1 0 7"></path>
                            <path d="M19 5a10 10 0 0 1 0 14"></path>
                        </svg>
                    </button>
                </div>

                <div class="tts-input-wrapper col-12 col-lg">
                    <label class="form-label" for="ttsGerman">Bahasa Jerman</label>
                    <input class="form-control" type="text" id="ttsGerman" placeholder="Hasil terjemahan bahasa Jerman..." readonly>
                </div>
            </div>
        </div>
    </section>

@endsection
