@extends('layouts.app')

@section('title', 'Vocabulary')
@section('page-title', 'Vocabulary')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span class="fw-semibold">{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="vocabulary-page d-flex flex-column gap-4">

        {{-- Header --}}
        <div class="vocabulary-header d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
            <div class="flex-grow-1">
                <span class="vocabulary-eyebrow">GERM.ID DICTIONARY</span>

                <h2>Vocabulary</h2>

                <p>
                    Pelajari kosakata bahasa Jerman dan tingkatkan kemampuan bahasamu.
                </p>
            </div>

            <div class="vocabulary-total card shadow-sm d-flex flex-row align-items-center gap-3">
                <span class="vocabulary-total-icon flex-shrink-0"><i class="bi bi-journal-text icon-theme-gold"></i></span>

                <div class="text-start">
                    <strong id="totalVocabulary">{{ $allVocabularies->count() }}</strong>
                    <span>Total Kosakata</span>
                </div>
            </div>

            <div class="vocabulary-add-wrap w-100 flex-shrink-0">
                <button type="button" id="openAddVocabulary" class="vocabulary-add-button btn btn-primary d-flex align-items-center justify-content-center gap-2 text-nowrap w-100" data-bs-toggle="modal" data-bs-target="#addVocabularyModal">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    Tambah kosakata
                </button>
            </div>
        </div>

        {{-- Modal Tambah Vocabulary --}}
        <div class="modal fade" id="addVocabularyModal" tabindex="-1" aria-labelledby="addVocabularyModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <div>
                            <span class="vocabulary-eyebrow">GERM.ID DICTIONARY</span>
                            <h3 class="modal-title fs-5 mt-1" id="addVocabularyModalLabel">Tambah kosakata</h3>
                            <p class="text-secondary small mb-0 mt-1">Tambahkan kosakata baru untuk dipelajari.</p>
                        </div>
                        <button type="button" id="closeAddVocabulary" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <form id="addVocabularyForm" action="{{ route('guru.vocabulary.simpan') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="newVocabularyMaterial">Materi</label>
                                    <select class="form-select" id="newVocabularyMaterial" name="material_id" required>
                                        <option value="">Pilih materi</option>
                                        @foreach ($materials as $mat)
                                            <option value="{{ $mat->id }}">{{ $mat->title }} ({{ $mat->classroom->name ?? 'Kelas' }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="newVocabularyWord">Kata Bahasa Jerman</label>
                                    <input class="form-control" type="text" id="newVocabularyWord" name="german_word" placeholder="Contoh: das Haus" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="newVocabularyTranslation">Terjemahan</label>
                                    <input class="form-control" type="text" id="newVocabularyTranslation" name="translation" placeholder="Contoh: Rumah" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="newVocabularyExample">Contoh kalimat bahasa Jerman</label>
                                    <textarea class="form-control" id="newVocabularyExample" name="example_sentence" placeholder="Contoh: Das Haus ist groß." rows="3"></textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="newVocabularyExampleTranslation">Terjemahan contoh kalimat</label>
                                    <textarea class="form-control" id="newVocabularyExampleTranslation" name="example_translation" placeholder="Contoh: Rumah itu besar." rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="cancelAddVocabulary" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan kosakata</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- TRANSLATE & TTS SECTION --}}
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

        {{-- Search & Filter --}}
        <div class="vocabulary-toolbar row g-3 align-items-end">
            <div class="vocabulary-search col-12 col-lg">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input class="form-control" type="text" id="searchVocabulary" placeholder="Cari kata Jerman atau terjemahannya..." autocomplete="off">
                    <button type="button" id="clearSearch" class="vocabulary-clear-search btn btn-outline-secondary" title="Hapus pencarian" hidden><i class="bi bi-x-lg"></i></button>
                </div>
            </div>

            <div class="vocabulary-filter col-12 col-lg-4">
                <label class="form-label mb-1" for="filterWordType">Pilih materi</label>
                <select class="form-select" id="filterWordType">
                    <option value="all">Semua Materi</option>
                    @foreach ($vocabulariesByMaterial as $mGroup)
                        <option value="mat-{{ $mGroup->id }}">{{ $mGroup->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="vocabulary-result-info small text-secondary">
            <span id="resultInfo">Menampilkan {{ $allVocabularies->count() }} kosakata</span>
        </div>

        {{-- Daftar Vocabulary dari Database --}}
        <div id="vocabularyContainer" class="vocabulary-list d-flex flex-column gap-4">
            @forelse ($vocabulariesByMaterial as $mIndex => $mGroup)
                <section class="vocabulary-material-group card border-0 shadow-sm p-3 p-md-4" data-material-group="mat-{{ $mGroup->id }}">
                    <div class="vocabulary-material-heading d-flex flex-column flex-md-row align-items-md-center gap-3">
                        <div class="vocabulary-material-icon"><i class="bi bi-book icon-theme-brown"></i></div>
                        <div>
                            <span class="vocabulary-material-label">MATERI {{ str_pad((string)($mIndex + 1), 2, '0', STR_PAD_LEFT) }} · {{ $mGroup->classroom->name ?? 'Kelas' }}</span>
                            <h3>{{ $mGroup->title }}</h3>
                            <p>{{ $mGroup->description ?? 'Kosakata materi pembelajaran' }}</p>
                        </div>
                        <span class="vocabulary-material-count">{{ $mGroup->vocabularies->count() }} kata</span>
                    </div>

                    <div class="vocabulary-word-list row g-3">
                        @foreach ($mGroup->vocabularies as $vocab)
                            <article class="vocabulary-card card col-12 col-lg-6 p-3 p-sm-4"
                                data-word="{{ $vocab->german_word }}"
                                data-translation="{{ $vocab->translation }}"
                                data-example="{{ $vocab->example_sentence ?? '' }}"
                                data-example-translation="{{ $vocab->example_translation ?? '' }}"
                                data-material="mat-{{ $mGroup->id }}">
                                <div class="vocabulary-card-main">
                                    <div class="vocabulary-word-info">
                                        <span class="vocabulary-word-type">Wortschatz</span>
                                        <h4 class="vocabulary-word">{{ $vocab->german_word }}</h4>
                                        <p class="vocabulary-translation">{{ $vocab->translation }}</p>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        <button type="button" class="vocabulary-audio-button btn btn-outline-secondary btn-sm" data-speak="{{ $vocab->german_word }}"
                                            aria-label="Dengarkan pengucapan {{ $vocab->german_word }}" title="Dengarkan pengucapan">
                                            <i class="bi bi-volume-up-fill"></i>
                                            <span>Dengarkan</span>
                                        </button>

                                        <button type="button" class="btn btn-outline-primary btn-sm edit-vocab-btn"
                                            data-bs-toggle="modal" data-bs-target="#editVocabularyModal"
                                            data-action="{{ route('guru.vocabulary.update', $vocab->id) }}"
                                            data-material-id="{{ $vocab->material_id }}"
                                            data-word="{{ $vocab->german_word }}"
                                            data-translation="{{ $vocab->translation }}"
                                            data-example="{{ $vocab->example_sentence ?? '' }}"
                                            data-example-translation="{{ $vocab->example_translation ?? '' }}"
                                            title="Edit kosakata">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form action="{{ route('guru.vocabulary.hapus', $vocab->id) }}" method="POST" onsubmit="return confirm('Hapus kosakata {{ $vocab->german_word }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus kosakata">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                @if ($vocab->example_sentence)
                                    <div class="vocabulary-example">
                                        <div class="vocabulary-example-heading">
                                            <span>Contoh kalimat</span>
                                            <button type="button" class="vocabulary-example-audio"
                                                data-speak="{{ $vocab->example_sentence }}"
                                                aria-label="Dengarkan contoh kalimat" title="Dengarkan contoh kalimat">
                                                <i class="bi bi-volume-up-fill"></i>
                                            </button>
                                        </div>
                                        <p class="vocabulary-example-de">{{ $vocab->example_sentence }}</p>
                                        @if ($vocab->example_translation)
                                            <p class="vocabulary-example-id">{{ $vocab->example_translation }}</p>
                                        @endif
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="card border border-2 border-secondary-subtle text-center p-4 p-md-5">
                    <i class="bi bi-journal-bookmark fs-1 icon-theme-gold"></i>
                    <h3 class="h5 mt-3">Belum ada kosakata di database</h3>
                    <p class="text-secondary mb-0">Klik tombol tambah kosakata untuk menambahkan kosakata baru.</p>
                </div>
            @endforelse
        </div>

        {{-- Kondisi jika tidak ada hasil pencarian --}}
        <div id="vocabularyEmpty" class="vocabulary-empty card border-0 shadow-sm text-center p-4 p-md-5" hidden>
            <div class="vocabulary-empty-icon"><i class="bi bi-search"></i></div>
            <h3>Kosakata tidak ditemukan</h3>
            <p>Tidak ada kosakata yang cocok dengan kata kunci pencarian Anda.</p>
            <button type="button" id="resetSearch" class="vocabulary-reset-button btn btn-outline-primary mx-auto">Reset pencarian</button>
        </div>

        <div id="audioStatus" class="visually-hidden" aria-live="polite"></div>

        {{-- Modal Edit Vocabulary --}}
        <div class="modal fade" id="editVocabularyModal" tabindex="-1" aria-labelledby="editVocabularyModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <div>
                            <span class="vocabulary-eyebrow">GERM.ID DICTIONARY</span>
                            <h3 class="modal-title fs-5 mt-1" id="editVocabularyModalLabel">Edit kosakata</h3>
                            <p class="text-secondary small mb-0 mt-1">Perbarui kosakata dan contoh kalimat.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <form id="editVocabularyForm" action="" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="editVocabularyMaterial">Materi</label>
                                    <select class="form-select" id="editVocabularyMaterial" name="material_id" required>
                                        <option value="">Pilih materi</option>
                                        @foreach ($materials as $mat)
                                            <option value="{{ $mat->id }}">{{ $mat->title }} ({{ $mat->classroom->name ?? 'Kelas' }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="editVocabularyWord">Kata Bahasa Jerman</label>
                                    <input class="form-control" type="text" id="editVocabularyWord" name="german_word" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="editVocabularyTranslation">Terjemahan</label>
                                    <input class="form-control" type="text" id="editVocabularyTranslation" name="translation" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="editVocabularyExample">Contoh kalimat bahasa Jerman</label>
                                    <textarea class="form-control" id="editVocabularyExample" name="example_sentence" rows="3"></textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="editVocabularyExampleTranslation">Terjemahan contoh kalimat</label>
                                    <textarea class="form-control" id="editVocabularyExampleTranslation" name="example_translation" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchVocabulary');
            const clearSearch = document.getElementById('clearSearch');
            const typeFilter = document.getElementById('filterWordType');
            const totalVocabulary = document.getElementById('totalVocabulary');
            const resultInfo = document.getElementById('resultInfo');
            const container = document.getElementById('vocabularyContainer');
            const emptyState = document.getElementById('vocabularyEmpty');
            const resetButton = document.getElementById('resetSearch');
            const audioStatus = document.getElementById('audioStatus');

            const cards = Array.from(container.querySelectorAll('.vocabulary-card'));

            function filterVocabulary() {
                const keyword = searchInput.value.trim().toLocaleLowerCase('id');
                const selectedMaterial = typeFilter.value;

                let visibleCount = 0;

                cards.forEach(function(card) {
                    const word = (card.dataset.word || '').toLocaleLowerCase('id');
                    const translation = (card.dataset.translation || '').toLocaleLowerCase('id');
                    const example = (card.dataset.example || '').toLocaleLowerCase('id');
                    const exampleTranslation = (card.dataset.exampleTranslation || '').toLocaleLowerCase('id');

                    const matchesKeyword = word.includes(keyword) ||
                        translation.includes(keyword) ||
                        example.includes(keyword) ||
                        exampleTranslation.includes(keyword);

                    const matchesMat = selectedMaterial === 'all' || card.dataset.material === selectedMaterial;

                    const isVisible = matchesKeyword && matchesMat;
                    card.hidden = !isVisible;

                    if (isVisible) visibleCount++;
                });

                container.querySelectorAll('.vocabulary-material-group').forEach(function(group) {
                    const visibleCards = group.querySelectorAll('.vocabulary-card:not([hidden])');
                    group.hidden = visibleCards.length === 0;

                    const countLabel = group.querySelector('.vocabulary-material-count');
                    if (countLabel) countLabel.textContent = visibleCards.length + ' kata';
                });

                if (totalVocabulary) totalVocabulary.textContent = visibleCount;
                if (resultInfo) resultInfo.textContent = 'Menampilkan ' + visibleCount + ' dari ' + cards.length + ' kosakata';

                emptyState.hidden = cards.length === 0 || visibleCount > 0;
                container.hidden = visibleCount === 0;
                clearSearch.hidden = searchInput.value.length === 0;
            }

            searchInput.addEventListener('input', filterVocabulary);
            typeFilter.addEventListener('change', filterVocabulary);

            clearSearch.addEventListener('click', function() {
                searchInput.value = '';
                filterVocabulary();
                searchInput.focus();
            });

            resetButton.addEventListener('click', function() {
                searchInput.value = '';
                typeFilter.value = 'all';
                filterVocabulary();
                searchInput.focus();
            });

            function speakGerman(text) {
                if (!('speechSynthesis' in window) || !('SpeechSynthesisUtterance' in window)) {
                    audioStatus.textContent = 'Browser ini belum mendukung fitur pengucapan otomatis.';
                    return;
                }

                if (!text) return;

                window.speechSynthesis.cancel();

                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'de-DE';
                utterance.rate = 0.85;
                utterance.pitch = 1;

                const voices = window.speechSynthesis.getVoices();
                const germanVoice = voices.find(v => v.lang.toLowerCase() === 'de-de') ||
                    voices.find(v => v.lang.toLowerCase().startsWith('de'));

                if (germanVoice) utterance.voice = germanVoice;

                window.speechSynthesis.speak(utterance);
            }

            container.addEventListener('click', function(event) {
                const editBtn = event.target.closest('.edit-vocab-btn');
                if (editBtn) {
                    document.getElementById('editVocabularyForm').action = editBtn.dataset.action || '';
                    document.getElementById('editVocabularyMaterial').value = editBtn.dataset.materialId || '';
                    document.getElementById('editVocabularyWord').value = editBtn.dataset.word || '';
                    document.getElementById('editVocabularyTranslation').value = editBtn.dataset.translation || '';
                    document.getElementById('editVocabularyExample').value = editBtn.dataset.example || '';
                    document.getElementById('editVocabularyExampleTranslation').value = editBtn.dataset.exampleTranslation || '';
                    return;
                }

                const audioButton = event.target.closest('[data-speak]');
                if (!audioButton) return;
                speakGerman(audioButton.dataset.speak);
            });

            filterVocabulary();
        });
    </script>
@endpush
