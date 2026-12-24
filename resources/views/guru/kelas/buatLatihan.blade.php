@extends('layouts.app')

@section('title', 'Buat Latihan — ' . $class['name'])

@section('page-title', 'Buat Latihan')

@section('content')

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
        <strong>Latihan belum berhasil disimpan.</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<style>
/* =============================================
   BUAT LATIHAN PAGE
   ============================================= */

.buat-latihan-wrap {
    display: flex;
    flex-direction: column;
    gap: 28px;
}

/* ── Header ── */
.bl-header {
    display: flex;
    align-items: flex-start;
    gap: 16px;
}

.bl-header .back-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: #f4f5f7;
    border-radius: 10px;
    color: #252a34;
    font-size: 18px;
    text-decoration: none;
    flex-shrink: 0;
    margin-top: 4px;
    transition: background .18s;
}

.bl-header .back-button:hover {
    background: #e8e9ed;
}

.bl-header-text .section-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    color: #9aa0ad;
    text-transform: uppercase;
}

.bl-header-text h2 {
    margin: 6px 0 4px;
    font-size: 28px;
    font-weight: 700;
    color: #1a1d23;
    line-height: 1.2;
}

.bl-header-text p {
    margin: 0;
    font-size: 14px;
    color: #7b7f8c;
}

/* ── Two-column layout ── */
.bl-body {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 24px;
    align-items: start;
}

/* ── Cards ── */
.bl-card {
    background: #fff;
    border: 1px solid #e8e9ed;
    border-radius: 14px;
    padding: 24px;
}

.bl-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #1a1d23;
    margin: 0 0 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.bl-card-title .step-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #252a34;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
}

/* ── Form fields ── */
.bl-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.bl-form-grid .full-width {
    grid-column: 1 / -1;
}

.bl-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.bl-field label {
    font-size: 13px;
    font-weight: 600;
    color: #3d424f;
}

.bl-field input,
.bl-field textarea,
.bl-field select {
    border: 1.5px solid #e0e2e8;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 14px;
    color: #1a1d23;
    background: #fafbfc;
    outline: none;
    transition: border-color .18s;
    font-family: inherit;
}

.bl-field input:focus,
.bl-field textarea:focus,
.bl-field select:focus {
    border-color: #d8bd45;
    background: #fff;
}

.bl-field textarea {
    resize: vertical;
    min-height: 72px;
}

/* ── Filters ── */
.bl-filters {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}

.bl-search {
    flex: 1;
    min-width: 180px;
    position: relative;
}

.bl-search input {
    width: 100%;
    box-sizing: border-box;
    border: 1.5px solid #e0e2e8;
    border-radius: 10px;
    padding: 9px 14px 9px 36px;
    font-size: 13.5px;
    color: #1a1d23;
    background: #fafbfc;
    outline: none;
    font-family: inherit;
    transition: border-color .18s;
}

.bl-search input:focus {
    border-color: #d8bd45;
    background: #fff;
}

.bl-search .search-icon {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    color: #9aa0ad;
    pointer-events: none;
}

.bl-bank-tabs {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.bl-bank-tab {
    border: 1.5px solid #e0e2e8;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    background: #fff;
    color: #7b7f8c;
    transition: all .18s;
    white-space: nowrap;
}

.bl-bank-tab:hover {
    border-color: #d8bd45;
    color: #252a34;
}

.bl-bank-tab.active {
    background: #252a34;
    border-color: #252a34;
    color: #fff;
}

/* ── Question list ── */
.bl-question-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.bl-q-card {
    border: 1.5px solid #e0e2e8;
    border-radius: 12px;
    padding: 14px 16px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    transition: border-color .18s, background .18s;
    cursor: pointer;
}

.bl-q-card:hover {
    border-color: #c0c4cf;
    background: #fafbfc;
}

.bl-q-card.selected {
    border-color: #d8bd45;
    background: #fffceb;
}

.bl-q-checkbox {
    width: 20px;
    height: 20px;
    border-radius: 6px;
    border: 2px solid #d0d3dc;
    flex-shrink: 0;
    margin-top: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    transition: all .15s;
    color: #fff;
}

.bl-q-card.selected .bl-q-checkbox {
    background: #d8bd45;
    border-color: #d8bd45;
}

.bl-q-body {
    flex: 1;
    min-width: 0;
}

.bl-q-meta {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 5px;
}

.bl-q-badge {
    display: inline-block;
    border-radius: 5px;
    padding: 2px 7px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}

.bl-q-badge.mc {
    background: #ede9fe;
    color: #6d28d9;
}

.bl-q-badge.sa {
    background: #d1fae5;
    color: #065f46;
}

.bl-q-bank {
    font-size: 11.5px;
    color: #9aa0ad;
    font-weight: 500;
}

.bl-q-text {
    font-size: 13.5px;
    font-weight: 500;
    color: #252a34;
    line-height: 1.45;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.bl-q-points-wrap {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
    flex-shrink: 0;
}

.bl-q-points-label {
    font-size: 11px;
    color: #9aa0ad;
    font-weight: 500;
}

.bl-q-points-input {
    width: 68px;
    border: 1.5px solid #e0e2e8;
    border-radius: 8px;
    padding: 5px 8px;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
    color: #1a1d23;
    background: #fff;
    outline: none;
    transition: border-color .18s;
    font-family: inherit;
}

.bl-q-points-input:focus {
    border-color: #d8bd45;
}

/* hide spinner arrows */
.bl-q-points-input::-webkit-inner-spin-button,
.bl-q-points-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* ── Empty state ── */
.bl-empty {
    text-align: center;
    padding: 40px 20px;
    color: #9aa0ad;
}

.bl-empty .empty-icon {
    font-size: 36px;
    margin-bottom: 10px;
}

.bl-empty p {
    font-size: 14px;
    margin: 0;
}

/* ── Right sidebar ── */
.bl-sidebar {
    display: flex;
    flex-direction: column;
    gap: 16px;
    position: sticky;
    top: 20px;
}

/* ── Total points display ── */
.bl-total-card {
    background: #252a34;
    color: #fff;
    border-radius: 14px;
    padding: 20px 22px;
    text-align: center;
}

.bl-total-label {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .06em;
    text-transform: uppercase;
    opacity: .7;
    margin-bottom: 8px;
}

.bl-total-value {
    font-size: 48px;
    font-weight: 800;
    color: #d8bd45;
    line-height: 1;
    margin-bottom: 4px;
}

.bl-total-unit {
    font-size: 13px;
    opacity: .6;
}

.bl-selected-count {
    margin-top: 12px;
    font-size: 13px;
    opacity: .75;
}

.bl-selected-count span {
    font-weight: 700;
    color: #d8bd45;
}

/* ── Submit button ── */
.bl-submit-btn {
    width: 100%;
    padding: 14px;
    background: #d8bd45;
    color: #1a1d23;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: opacity .18s, transform .15s;
    font-family: inherit;
}

.bl-submit-btn:hover {
    opacity: .92;
    transform: translateY(-1px);
}

.bl-submit-btn:disabled {
    opacity: .45;
    cursor: not-allowed;
    transform: none;
}

/* ── Selected list in sidebar ── */
.bl-selected-list-card {
    max-height: 320px;
    overflow-y: auto;
}

.bl-selected-items {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.bl-sel-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 8px 10px;
    background: #f8f9fb;
    border-radius: 8px;
}

.bl-sel-item-text {
    font-size: 12.5px;
    color: #3d424f;
    flex: 1;
    min-width: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.bl-sel-item-pts {
    font-size: 12px;
    font-weight: 700;
    color: #d8bd45;
    flex-shrink: 0;
}

.bl-sel-remove {
    font-size: 14px;
    color: #c0c4cf;
    cursor: pointer;
    flex-shrink: 0;
    line-height: 1;
    background: none;
    border: none;
    padding: 0;
    transition: color .15s;
}

.bl-sel-remove:hover {
    color: #ef4444;
}

.bl-no-selected {
    text-align: center;
    padding: 20px 12px;
    color: #b0b5c0;
    font-size: 13px;
}

.bl-validation-msg {
    display: none;
    color: #dc2626;
    font-size: 12.5px;
    font-weight: 600;
    text-align: center;
    padding: 8px;
    background: #fef2f2;
    border-radius: 8px;
}

/* Responsive layout: stack the form and summary before the question list narrows. */
@media (max-width: 991.98px) {
    .bl-body {
        grid-template-columns: minmax(0, 1fr);
    }

    .bl-sidebar {
        position: static;
        top: auto;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
    }

    .bl-total-card,
    .bl-validation-msg,
    .bl-submit-btn,
    .bl-selected-list-card {
        min-width: 0;
    }
}

@media (max-width: 767.98px) {
    .buat-latihan-wrap { gap: 20px; }
    .bl-header { gap: 12px; }
    .bl-header-text h2 { font-size: clamp(1.35rem, 5vw, 1.75rem); }
    .bl-header-text p { font-size: .85rem; line-height: 1.5; }
    .bl-card { min-width: 0; padding: 18px; }
    .bl-form-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
    .bl-form-grid .full-width { grid-column: auto; }
    .bl-filters { align-items: stretch; }
    .bl-search { width: 100%; min-width: 0; }
    .bl-bank-tabs { width: 100%; overflow-x: auto; flex-wrap: nowrap; padding-bottom: 4px; }
    .bl-bank-tab { flex: 0 0 auto; }
    .bl-q-card { gap: 10px; padding: 12px; }
    .bl-q-text { white-space: normal; overflow: visible; text-overflow: clip; overflow-wrap: anywhere; }
    .bl-q-points-wrap { align-items: flex-start; }
    .bl-sidebar { grid-template-columns: minmax(0, 1fr); gap: 12px; }
    .bl-total-card, .bl-validation-msg, .bl-submit-btn, .bl-selected-list-card { grid-column: 1; }
    .bl-submit-btn { position: sticky; bottom: 10px; z-index: 5; box-shadow: 0 4px 18px rgba(0, 0, 0, .16); }
}

@media (max-width: 420px) {
    .bl-card { padding: 14px; }
    .bl-q-card { flex-wrap: wrap; }
    .bl-q-body { flex: 1 1 calc(100% - 34px); }
    .bl-q-points-wrap { margin-left: 34px; }
    .bl-total-value { font-size: 40px; }
}
</style>

{{-- HIDDEN FORM (submitted by JS) --}}
<form id="buatLatihanForm"
      method="POST"
      action="{{ route('guru.kelas.latihan.simpan', $class['id']) }}">
    @csrf
    <input type="hidden" name="title"            id="hTitle">
    <input type="hidden" name="description"      id="hDescription">
    <input type="hidden" name="activity_type"    id="hType">
    <input type="hidden" name="type"             id="hTypeLegacy">
    <input type="hidden" name="duration_minutes"     id="hDuration">
    <input type="hidden" name="deadline"              id="hDeadline">
    <input type="hidden" name="max_attempts"         id="hAttempts">
    <input type="hidden" name="show_correct_answers" id="hShowCorrectAnswers" value="1">
    <input type="hidden" name="total_points"         id="hTotalPoints" value="0">
    {{-- selected_questions[] hidden inputs are injected dynamically by JS --}}
    <div id="hSelectedQuestionsContainer"></div>
</form>

<div class="buat-latihan-wrap">

    {{-- ── HEADER ── --}}
    <div class="bl-header">
        <a href="{{ route('guru.kelas.detail', $class['id']) }}" class="back-button"><i class="bi bi-arrow-left"></i></a>
        <div class="bl-header-text">
            <span class="section-label">{{ $class['name'] }} · Latihan</span>
            <h2>Buat Latihan Baru</h2>
            <p>Pilih soal dari bank soal dan atur bobot poin untuk setiap soal.</p>
        </div>
    </div>

    {{-- ── BODY ── --}}
    <div class="bl-body">

        {{-- ── LEFT: Form + Question Picker ── --}}
        <div style="display:flex;flex-direction:column;gap:20px;">

            {{-- ── Step 1 — Info Latihan ── --}}
            <div class="bl-card">
                <p class="bl-card-title">
                    <span class="step-badge">1</span>
                    Informasi Latihan
                </p>

                <div class="bl-form-grid">

                    <div class="bl-field full-width">
                        <label for="fieldTitle">Judul Latihan <span style="color:#dc2626">*</span></label>
                        <input class="form-control"
                               type="text"
                               id="fieldTitle"
                               placeholder="cth. Latihan Kosakata Kapitel 2"
                               autocomplete="off"
                               required>
                    </div>

                    <div class="bl-field full-width">
                        <label for="fieldDescription">Deskripsi</label>
                        <textarea class="form-control" id="fieldDescription"
                                  placeholder="Tuliskan deskripsi singkat tentang latihan ini..."></textarea>
                    </div>

                    <div class="bl-field">
                        <label for="fieldType">Jenis Aktivitas</label>
                        <select class="form-select" id="fieldType">
                            <option value="Exercise">Latihan (Exercise)</option>
                            <option value="Quiz">Kuis (Quiz)</option>
                        </select>
                    </div>

                    <div class="bl-field">
                        <label for="fieldDuration">Durasi Pengerjaan <span style="color:#6b7280;font-weight:400;">(dalam menit)</span></label>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <input class="form-control" type="number"
                                   id="fieldDuration"
                                   min="1"
                                   max="300"
                                   step="1"
                                   value="30"
                                   placeholder="30"
                                   style="flex:1;">
                            <span style="font-size:13px;font-weight:600;color:#6b7280;white-space:nowrap;">menit</span>
                        </div>
                    </div>

                    <div class="bl-field">
                        <label for="fieldAttempts">Kesempatan Pengerjaan</label>
                        <select class="form-select" id="fieldAttempts">
                            <option value="0" selected>Tidak terbatas</option>
                            <option value="1">1 kali kesempatan</option>
                            <option value="2">2 kali kesempatan</option>
                            <option value="3">3 kali kesempatan</option>
                            <option value="5">5 kali kesempatan</option>
                            <option value="10">10 kali kesempatan</option>
                        </select>
                        <small id="attemptsHint" class="text-muted d-block mt-1" style="font-size:12px;">Latihan dapat diulang sesuai batas yang dipilih; Kuis otomatis dibatasi 1 kali.</small>
                    </div>

                    <div class="bl-field full-width">
                        <label for="fieldDeadline">Deadline <span style="color:#6b7280;font-weight:400;">(opsional)</span></label>
                        <input class="form-control" type="datetime-local" id="fieldDeadline">
                        <small class="text-muted d-block mt-1" style="font-size:12px;">Kosongkan jika latihan tidak memiliki deadline. Jika diisi, waktunya harus di masa depan.</small>
                    </div>

                    <div class="bl-field full-width">
                        <label for="fieldShowAnswers">Tampilkan Kunci Jawaban Setelah Selesai</label>
                        <select class="form-select" id="fieldShowAnswers">
                            <option value="1" selected>Ya, tampilkan jawaban benar saat murid review</option>
                            <option value="0">Tidak, murid hanya bisa review tanpa melihat jawaban benar</option>
                        </select>
                    </div>

                </div>
            </div>{{-- /Step 1 --}}


            {{-- ── Step 2 — Pilih Soal dari Bank ── --}}
            <div class="bl-card">
                <p class="bl-card-title">
                    <span class="step-badge">2</span>
                    Pilih Soal dari Bank Soal
                </p>

                {{-- Filters --}}
                <div class="bl-filters">
                    <div class="bl-search">
                        <span class="search-icon"><i class="bi bi-search text-muted"></i></span>
                        <input class="form-control"
                               type="text"
                               id="searchInput"
                               placeholder="Cari soal..."
                               oninput="filterQuestions()">
                    </div>
                    <div class="bl-bank-tabs">
                        <button class="bl-bank-tab active"
                                onclick="setBank('all', this)">
                            Semua Bank
                        </button>
                        @foreach($banks as $bank)
                            <button class="bl-bank-tab"
                                    onclick="setBank('{{ $bank['id'] }}', this)">
                                {{ $bank['title'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Question cards --}}
                <div class="bl-question-list" id="questionList">

                    @forelse($allQuestions as $q)
                        <div class="bl-q-card"
                             id="qcard-{{ $q['id'] }}"
                             data-qid="{{ $q['id'] }}"
                             data-bank="{{ $q->question_bank_id }}"
                             data-text="{{ mb_strtolower($q['question']) }}"
                             data-type="{{ $q['type'] }}"
                             data-default="{{ $q['points'] ?? 10 }}"
                             onclick="toggleQuestion('{{ $q['id'] }}', event)">

                            {{-- Checkbox indicator --}}
                            <div class="bl-q-checkbox" id="chk-{{ $q['id'] }}"></div>

                            {{-- Body --}}
                            <div class="bl-q-body">
                                <div class="bl-q-meta">
                                    <span class="bl-q-badge {{ $q['type'] === 'multiple_choice' ? 'mc' : 'sa' }}">
                                        {{ $q['type'] === 'multiple_choice' ? 'Pilihan Ganda' : 'Jawaban Singkat' }}
                                    </span>
                                    <span class="bl-q-badge" style="background:#f1f3f6;color:#7b7f8c;">
                                        {{ $q['category'] }}
                                    </span>
                                    <span class="bl-q-bank">· {{ $q['bank_title'] }}</span>
                                </div>
                                <div class="bl-q-text">{{ $q['question'] }}</div>
                            </div>

                            {{-- Points input (hidden initially) --}}
                            <div class="bl-q-points-wrap" id="pts-wrap-{{ $q['id'] }}" style="display:none;">
                                <span class="bl-q-points-label">Bobot Poin</span>
                                <input type="number"
                                       class="bl-q-points-input form-control"
                                       id="pts-{{ $q['id'] }}"
                                       value="{{ $q['points'] ?? 10 }}"
                                       min="0"
                                       max="1000"
                                       step="0.01"
                                       onclick="event.stopPropagation()"
                                       oninput="recalcTotal()">
                            </div>

                        </div>
                    @empty
                        <div class="bl-empty">
                            <div class="empty-icon"><i class="bi bi-clipboard-x icon-theme-muted"></i></div>
                            <p>Belum ada soal di bank soal.</p>
                        </div>
                    @endforelse

                    {{-- No results (search) --}}
                    <div class="bl-empty" id="noResults" style="display:none;">
                        <div class="empty-icon"><i class="bi bi-search icon-theme-muted"></i></div>
                        <p>Tidak ada soal yang cocok dengan pencarian.</p>
                    </div>

                </div>{{-- /question list --}}
            </div>{{-- /Step 2 --}}

        </div>{{-- /left --}}


        {{-- ── RIGHT: Summary Sidebar ── --}}
        <div class="bl-sidebar">

            {{-- Total Points card --}}
            <div class="bl-total-card">
                <div class="bl-total-label">Total Nilai Maksimal</div>
                <div class="bl-total-value" id="displayTotal">0</div>
                <div class="bl-total-unit">Poin</div>
                <div class="bl-selected-count">
                    <span id="displayCount">0</span> soal dipilih
                </div>
            </div>

            {{-- Validation warning --}}
            <div class="bl-validation-msg" id="validationMsg">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Pilih minimal 1 soal sebelum menyimpan.
            </div>

            {{-- Submit button --}}
            <button class="bl-submit-btn btn btn-warning" id="submitBtn" onclick="submitLatihan()" disabled>
                <i class="bi bi-floppy me-1"></i> Simpan Latihan
            </button>

            {{-- Selected questions list --}}
            <div class="bl-card bl-selected-list-card">
                <p class="bl-card-title" style="margin-bottom:12px;">
                    <i class="bi bi-list-check me-1 icon-theme-gold"></i> Soal Terpilih
                </p>
                <div id="selectedList">
                    <div class="bl-no-selected">Belum ada soal dipilih.</div>
                </div>
            </div>

        </div>{{-- /sidebar --}}

    </div>{{-- /bl-body --}}

</div>{{-- /wrap --}}

@endsection


@push('scripts')
<script>
(function () {
    // ── State ──────────────────────────────────────────────
    const selectedIds  = new Set();   // selected question IDs
    let   activeBankId = 'all';       // current bank filter

    // ── Toggle select/deselect a question ─────────────────
    window.toggleQuestion = function (qid, evt) {
        // Prevent triggering when user clicks on the points input
        if (evt && evt.target.classList.contains('bl-q-points-input')) return;

        const card = document.getElementById('qcard-' + qid);
        const chk  = document.getElementById('chk-'  + qid);
        const ptsWrap = document.getElementById('pts-wrap-' + qid);

        if (selectedIds.has(qid)) {
            selectedIds.delete(qid);
            card.classList.remove('selected');
            chk.textContent = '';
            ptsWrap.style.display = 'none';
        } else {
            selectedIds.add(qid);
            card.classList.add('selected');
            chk.textContent = '✓';
            ptsWrap.style.display = 'flex';
        }

        recalcTotal();
        rebuildSelectedList();
        toggleSubmit();
    };

    // Blank means the question's bank weight (normally 10); an explicit 0 stays 0.
    function getQuestionPoints(qid) {
        const input = document.getElementById('pts-' + qid);
        const card = document.getElementById('qcard-' + qid);
        const parsedDefault = Number(card?.dataset.default);
        const defaultPoints = Number.isFinite(parsedDefault) ? parsedDefault : 10;

        if (!input || input.value.trim() === '') return defaultPoints;

        const points = Number(input.value);
        return Number.isFinite(points) && points >= 0 ? points : 0;
    }

    function formatPoints(points) {
        return Number.isInteger(points) ? String(points) : points.toFixed(2).replace(/0+$/, '').replace(/\.$/, '');
    }

    // ── Recalculate total points ────────────────────────────
    window.recalcTotal = function () {
        let total = 0;
        selectedIds.forEach(qid => {
            total += getQuestionPoints(qid);
        });
        document.getElementById('displayTotal').textContent = formatPoints(total);
        document.getElementById('hTotalPoints').value       = total.toFixed(2);
    };

    // ── Rebuild sidebar selected-questions list ─────────────
    function rebuildSelectedList() {
        const container = document.getElementById('selectedList');
        document.getElementById('displayCount').textContent = selectedIds.size;

        if (selectedIds.size === 0) {
            container.innerHTML = '<div class="bl-no-selected">Belum ada soal dipilih.</div>';
            return;
        }

        let html = '<div class="bl-selected-items">';
        selectedIds.forEach(qid => {
            const card = document.getElementById('qcard-' + qid);
            const text = card ? card.querySelector('.bl-q-text').textContent.trim() : qid;
            const ptsVal = getQuestionPoints(qid);

            html += `
                <div class="bl-sel-item" id="sel-item-${qid}">
                    <span class="bl-sel-item-text" title="${escHtml(text)}">${escHtml(text)}</span>
                    <span class="bl-sel-item-pts">${formatPoints(ptsVal)} poin</span>
                    <button class="bl-sel-remove"
                            title="Hapus"
                            onclick="removeQuestion('${qid}')">✕</button>
                </div>`;
        });
        html += '</div>';
        container.innerHTML = html;
    }

    // ── Remove from sidebar ─────────────────────────────────
    window.removeQuestion = function (qid) {
        selectedIds.delete(qid);
        const card = document.getElementById('qcard-' + qid);
        const chk  = document.getElementById('chk-'  + qid);
        const ptsWrap = document.getElementById('pts-wrap-' + qid);
        if (card) card.classList.remove('selected');
        if (chk)  chk.textContent = '';
        if (ptsWrap) ptsWrap.style.display = 'none';

        recalcTotal();
        rebuildSelectedList();
        toggleSubmit();
    };

    // ── Enable / disable submit button ─────────────────────
    function toggleSubmit() {
        const btn = document.getElementById('submitBtn');
        btn.disabled = selectedIds.size === 0;
    }

    // ── Filter by bank ──────────────────────────────────────
    window.setBank = function (bankId, tabEl) {
        activeBankId = bankId;
        document.querySelectorAll('.bl-bank-tab').forEach(t => t.classList.remove('active'));
        if (tabEl) tabEl.classList.add('active');
        filterQuestions();
    };

    // ── Filter by search + bank ─────────────────────────────
    window.filterQuestions = function () {
        const term  = (document.getElementById('searchInput').value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.bl-q-card');
        let   visible = 0;

        cards.forEach(card => {
            const matchBank = activeBankId === 'all' || card.dataset.bank == activeBankId;
            const matchText = !term || card.dataset.text.includes(term);
            const show = matchBank && matchText;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('noResults').style.display = visible === 0 ? '' : 'none';
    };

    // ── Sinkronisasi aturan jenis aktivitas (Quiz = 1x kesempatan) ──
    const fieldTypeEl = document.getElementById('fieldType');
    const fieldAttemptsEl = document.getElementById('fieldAttempts');
    function syncAttemptsByType() {
        const isQuiz = (fieldTypeEl.value || '').toLowerCase() === 'quiz';
        if (isQuiz) {
            fieldAttemptsEl.value = '1';
            fieldAttemptsEl.disabled = true;
        } else {
            fieldAttemptsEl.disabled = false;
        }
    }
    fieldTypeEl.addEventListener('change', syncAttemptsByType);
    syncAttemptsByType();

    const fieldDeadlineEl = document.getElementById('fieldDeadline');
    function updateDeadlineMinimum() {
        const earliest = new Date();
        earliest.setMinutes(earliest.getMinutes() + 1);
        earliest.setSeconds(0, 0);
        const pad = value => String(value).padStart(2, '0');
        fieldDeadlineEl.min = `${earliest.getFullYear()}-${pad(earliest.getMonth() + 1)}-${pad(earliest.getDate())}T${pad(earliest.getHours())}:${pad(earliest.getMinutes())}`;
    }
    updateDeadlineMinimum();

    // ── Final form submission ───────────────────────────────
    window.submitLatihan = function () {
        const validMsg = document.getElementById('validationMsg');

        if (selectedIds.size === 0) {
            validMsg.style.display = 'block';
            return;
        }
        validMsg.style.display = 'none';

        // Sync hidden fields from visible inputs
        const titleVal = document.getElementById('fieldTitle').value.trim();
        const rawType = (document.getElementById('fieldType').value || 'exercise').toLowerCase();
        document.getElementById('hTitle').value       = titleVal;
        document.getElementById('hDescription').value = document.getElementById('fieldDescription').value.trim();
        document.getElementById('hType').value        = rawType;
        if (document.getElementById('hTypeLegacy')) {
            document.getElementById('hTypeLegacy').value = rawType;
        }
        const durRaw = parseInt(document.getElementById('fieldDuration').value, 10);
        document.getElementById('hDuration').value           = (!isNaN(durRaw) && durRaw >= 1) ? durRaw : 30;
        updateDeadlineMinimum();
        if (fieldDeadlineEl.value && new Date(fieldDeadlineEl.value) <= new Date()) {
            fieldDeadlineEl.setCustomValidity('Deadline harus berada di masa depan.');
            fieldDeadlineEl.reportValidity();
            fieldDeadlineEl.focus();
            return;
        }
        fieldDeadlineEl.setCustomValidity('');
        document.getElementById('hDeadline').value = fieldDeadlineEl.value;
        document.getElementById('hAttempts').value           = document.getElementById('fieldAttempts').value || '0';
        document.getElementById('hShowCorrectAnswers').value = document.getElementById('fieldShowAnswers').value || '1';

        // Require a title
        if (!document.getElementById('hTitle').value) {
            document.getElementById('fieldTitle').focus();
            return;
        }

        // Inject selected_questions[] hidden inputs
        const container = document.getElementById('hSelectedQuestionsContainer');
        container.innerHTML = '';
        selectedIds.forEach(qid => {
            const inp = document.createElement('input');
            inp.type  = 'hidden';
            inp.name  = 'selected_questions[]';
            inp.value = qid;
            container.appendChild(inp);

            const ptsInp = document.createElement('input');
            ptsInp.type  = 'hidden';
            ptsInp.name  = 'question_points[' + qid + ']';
            ptsInp.value = getQuestionPoints(qid).toFixed(2);
            container.appendChild(ptsInp);
        });

        document.getElementById('buatLatihanForm').submit();
    };

    // ── Utility ─────────────────────────────────────────────
    function escHtml(str) {
        return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // Keep sidebar pts labels in sync when user edits a points input
    document.querySelectorAll('.bl-q-points-input').forEach(input => {
        input.addEventListener('input', function () {
            rebuildSelectedList();
        });
    });

})();
</script>
@endpush
