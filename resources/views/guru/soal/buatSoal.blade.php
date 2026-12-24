@extends('layouts.app')

@php
    $isEdit = !empty($selectedBank);
    $pageTitle = $isEdit ? 'Kelola & Tambah Soal' : 'Buat Bank Soal';
    $backUrl = $isEdit ? route('guru.soal.detail', $selectedBank->id) : route('guru.soal.index');
@endphp

@section('title', $pageTitle)
@section('page-title', $pageTitle)

@section('content')

    <section class="page-header">
        <div>
            <a href="{{ $backUrl }}" class="back-link" style="display: inline-block; margin-bottom: 12px; color: #777; text-decoration: none; font-size: 13px;">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke {{ $isEdit ? 'Detail Bank Soal' : 'Bank Soal' }}
            </a>

            <span class="section-label">BANK SOAL</span>

            <h2>{{ $isEdit ? 'Kelola Soal: ' . $selectedBank->name : 'Buat Bank Soal' }}</h2>

            <p>
                {{ $isEdit ? 'Ubah informasi bank soal atau tambahkan soal baru ke dalam bank soal ini.' : 'Buat kelompok soal yang dapat digunakan kembali dalam berbagai latihan.' }}
            </p>
        </div>
    </section>

    @if (isset($errors) && $errors->any())
        <div style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 18px; border-radius: 10px; margin-bottom: 24px;">
            <strong style="display: block; margin-bottom: 6px;">Terdapat kesalahan pada input:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="create-question-card">

        <div class="create-question-header">
            <div>
                <h3>Informasi Bank Soal</h3>

                <p>
                    {{ $isEdit ? 'Anda dapat memperbarui nama dan deskripsi bank soal di bawah ini.' : 'Tentukan nama dan deskripsi bank soal yang akan dibuat.' }}
                </p>
            </div>
        </div>

        <form action="{{ route('guru.soal.simpan') }}" method="POST" id="bankSoalForm" enctype="multipart/form-data">
            @csrf

            @if($isEdit)
                <input type="hidden" name="bank_id" value="{{ $selectedBank->id }}">
            @endif

            <div class="question-form">

                {{-- JUDUL BANK SOAL --}}
                <div class="form-group">
                    <label for="questionBankTitle">
                        Judul Bank Soal <span style="color: #ef4444;">*</span>
                    </label>
                    <input
                        type="text"
                        id="questionBankTitle"
                        name="bank_name"
                        value="{{ old('bank_name', $selectedBank->name ?? '') }}"
                        placeholder="Contoh: Kosakata Bahasa Jerman A1"
                        required
                    >
                </div>

                {{-- DESKRIPSI BANK SOAL --}}
                <div class="form-group">
                    <label for="questionBankDescription">
                        Deskripsi
                    </label>
                    <textarea
                        id="questionBankDescription"
                        name="bank_description"
                        rows="4"
                        placeholder="Jelaskan isi atau tujuan dari bank soal ini..."
                    >{{ old('bank_description', $selectedBank->description ?? '') }}</textarea>
                </div>

                {{-- SOAL DALAM BANK SOAL --}}
                <div class="question-bank-builder">

                    <div class="question-bank-builder-header">
                        <div>
                            <h3>
                                Soal dalam Bank Soal
                            </h3>
                            <p>
                                Tambahkan atau sesuaikan soal yang ada di dalam bank soal ini.
                            </p>
                        </div>

                        <span class="question-count" id="questionCount">
                            0 Soal
                        </span>
                    </div>

                    {{-- DAFTAR SOAL --}}
                    <div id="questionList">
                        <div class="empty-question-state" id="emptyQuestionState">
                            <div class="empty-question-icon">
                                ?
                            </div>

                            <h4>
                                Belum ada soal
                            </h4>

                            <p>
                                Tambahkan soal pertama ke dalam bank soal ini.
                            </p>
                        </div>
                    </div>

                    {{-- BUTTON TAMBAH SOAL --}}
                    <button type="button" class="add-question-button" id="addQuestionButton">
                        + Tambah Soal
                    </button>

                </div>

                {{-- ACTION --}}
                <div class="question-form-actions">
                    <a href="{{ $backUrl }}" class="secondary-button">
                        Batal
                    </a>

                    <button type="submit" class="primary-button" id="submitBtn">
                        {{ $isEdit ? 'Simpan Perubahan & Soal' : 'Simpan Bank Soal' }}
                    </button>
                </div>

            </div>
        </form>

    </section>

@endsection

@push('scripts')
    <script>
        let questionCounter = 0;
        const letters = ['A', 'B', 'C', 'D', 'E', 'F'];
        const existingQuestionsData = @json($selectedBank ? $selectedBank->questions : []);

        /*
        |--------------------------------------------------------------------------
        | TAMBAH SOAL (BARU ATAU DARI DATA EXIST)
        |--------------------------------------------------------------------------
        */
        function addQuestion(initialData = null) {
            const emptyState = document.getElementById('emptyQuestionState');
            if (emptyState) {
                emptyState.remove();
            }

            const qIndex = questionCounter++;
            const questionList = document.getElementById('questionList');
            const displayNum = questionList.querySelectorAll('.question-editor-card').length + 1;

            const qId = initialData && initialData.id ? initialData.id : '';
            let selectedType = 'multiple_choice';
            if (initialData) {
                if (initialData.question_type === 'short_answer') {
                    selectedType = 'short_answer';
                } else if (initialData.selection_mode === 'multiple') {
                    selectedType = 'multiple_select';
                } else {
                    selectedType = 'multiple_choice';
                }
            }
            const qText = initialData && initialData.question_text ? initialData.question_text : '';

            const questionCard = document.createElement('div');
            questionCard.className = 'question-editor-card';
            questionCard.dataset.questionIndex = qIndex;
            questionCard.dataset.displayNumber = displayNum;
            questionCard.id = 'soal-' + displayNum;
            if (qId) {
                questionCard.setAttribute('data-question-id', qId);
            }

            // Options mapping
            const optionsData = (initialData && initialData.options && initialData.options.length) 
                ? initialData.options 
                : [
                    { option_text: '', score_percentage: 100 },
                    { option_text: '', score_percentage: 0 },
                    { option_text: '', score_percentage: 0 },
                    { option_text: '', score_percentage: 0 }
                ];

            // Answers mapping (short answer)
            const answersData = (initialData && initialData.answers && initialData.answers.length)
                ? initialData.answers
                : [{ answer_text: '', score_percentage: 100 }];

            const isMultiSelect = (selectedType === 'multiple_select');
            const selectorType = isMultiSelect ? 'checkbox' : 'radio';

            questionCard.innerHTML = `
                ${qId ? `<input type="hidden" name="questions[${qIndex}][id]" value="${qId}">` : ''}
                <div class="question-editor-header">
                    <div>
                        <span class="question-number">
                            Soal ${questionList.querySelectorAll('.question-editor-card').length + 1}
                        </span>
                        <h4>Pertanyaan</h4>
                    </div>

                    <button
                        type="button"
                        class="remove-question-button"
                        onclick="removeQuestion(this)"
                    >
                        Hapus
                    </button>
                </div>

                <div class="question-editor-body">
                    {{-- BARIS JENIS SOAL --}}
                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label>Jenis Soal</label>
                            <select
                                name="questions[${qIndex}][question_type]"
                                class="question-type-select"
                                onchange="changeQuestionType(this)"
                            >
                                <option value="multiple_choice" ${selectedType === 'multiple_choice' ? 'selected' : ''}>Pilihan Ganda (Satu Jawaban)</option>
                                <option value="multiple_select" ${selectedType === 'multiple_select' ? 'selected' : ''}>Pilihan Ganda Kompleks (Banyak Jawaban)</option>
                                <option value="short_answer" ${selectedType === 'short_answer' ? 'selected' : ''}>Jawaban Singkat</option>
                            </select>
                        </div>
                    </div>

                    {{-- AUDIO LISTENING SECTION (UPLOAD AUDIO ONLY) --}}
                    <div class="form-group" style="background: #fafaf9; border: 1px dashed #d6d3d1; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px;">
                        <label style="font-weight: 600; font-size: 13px; color: #44403c; display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                            <span style="display: inline-flex; align-items: center; gap: 6px;">
                                <i class="bi bi-headphones icon-theme-brown"></i> Audio Soal Listening (Hören)
                                <small style="font-weight: normal; color: #78716c;">(Opsional)</small>
                            </span>
                            <span style="font-size: 11px; font-weight: normal; color: #78716c;">MP3, WAV, M4A, OGG, AAC (Maks. 20MB)</span>
                        </label>
                        <p style="font-size: 12px; color: #78716c; margin: 0 0 8px;">
                            Upload file audio rekaman jika soal ini memerlukan kemampuan mendengar (Hören). Siswa dapat memutar ulang audio saat latihan.
                        </p>

                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <input
                                type="file"
                                name="questions[${qIndex}][audio_file]"
                                accept="audio/*"
                                style="font-size: 13px; color: #44403c;"
                                onchange="handleAudioPreview(this, ${qIndex})"
                            >

                            ${initialData && initialData.audio_url ? `
                                <div class="existing-audio-box" style="margin-top: 6px; padding: 8px 12px; background: #fff; border: 1px solid #e7e5e4; border-radius: 6px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                                        <span style="font-size: 12px; font-weight: 600; color: #15803d;"><i class="bi bi-check-circle-fill me-1"></i> Audio Tersimpan:</span>
                                        <label style="font-size: 11.5px; color: #ef4444; display: inline-flex; align-items: center; gap: 4px; cursor: pointer;">
                                            <input type="checkbox" name="questions[${qIndex}][remove_audio]" value="1">
                                            Hapus audio ini saat disimpan
                                        </label>
                                    </div>
                                    <audio controls preload="metadata" style="width: 100%; height: 34px;">
                                        <source src="${escapeHtml(initialData.audio_url)}" type="audio/mpeg">
                                    </audio>
                                </div>
                            ` : ''}

                            <div class="audio-live-preview-box" id="audio-preview-${qIndex}" style="display: none; margin-top: 4px; padding: 8px 12px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px;">
                                <span style="display: block; font-size: 11.5px; font-weight: 600; color: #166534; margin-bottom: 4px;">Pratinjau Audio Baru:</span>
                                <audio controls preload="metadata" style="width: 100%; height: 34px;"></audio>
                            </div>
                        </div>
                    </div>

                    {{-- PERTANYAAN --}}
                    <div class="form-group">
                        <label>Pertanyaan <span style="color: #ef4444;">*</span></label>
                        <textarea
                            name="questions[${qIndex}][question_text]"
                            rows="4"
                            placeholder="Tuliskan teks pertanyaan soal..."
                            required
                        >${escapeHtml(qText)}</textarea>
                    </div>

                    {{-- PILIHAN GANDA (SINGLE / MULTIPLE) --}}
                    <div class="question-answer-section">
                        <div class="multiple-choice-options" style="${selectedType !== 'short_answer' ? 'display: block;' : 'display: none;'}">
                            <div class="question-answer-header">
                                <div>
                                    <h5 class="options-header-title">
                                        ${isMultiSelect ? 'Pilihan Ganda Kompleks & Persentase Nilai' : 'Pilihan Jawaban & Persentase Nilai'}
                                    </h5>
                                    <p class="options-header-desc">
                                        ${isMultiSelect 
                                            ? 'Centang semua jawaban yang benar (nilai otomatis terbagi proporsional), atau tentukan persentase nilai di sebelah kanan.' 
                                            : 'Pilih tombol radio untuk jawaban 100% benar, atau sesuaikan nilai persentase di sebelah kanan.'}
                                    </p>
                                </div>
                            </div>

                            ${[0, 1, 2, 3].map(optIdx => {
                                const opt = optionsData[optIdx] || { option_text: '', score_percentage: optIdx === 0 ? 100 : 0 };
                                const pct = opt.score_percentage !== undefined ? parseFloat(opt.score_percentage) : (optIdx === 0 ? 100 : 0);
                                const isChecked = pct > 0;
                                const textVal = opt.option_text || '';

                                return `
                                    <div class="answer-option">
                                        <input
                                            type="${selectorType}"
                                            class="option-correct-selector"
                                            name="questions[${qIndex}][correct_selector]"
                                            value="${optIdx}"
                                            ${isChecked ? 'checked' : ''}
                                            title="${isMultiSelect ? 'Centang jika opsi ini benar' : 'Pilih sebagai kunci jawaban utama (100%)'}"
                                            onchange="handleOptionSelectorChange(this)"
                                        >

                                        <span class="answer-label">${letters[optIdx]}</span>

                                        <input
                                            type="text"
                                            name="questions[${qIndex}][options][${optIdx}][text]"
                                            value="${escapeHtml(textVal)}"
                                            placeholder="Pilihan jawaban ${letters[optIdx]}"
                                            ${selectedType !== 'short_answer' && optIdx < 2 ? 'required' : ''}
                                        >

                                        <div class="answer-pct-group" title="Persentase nilai jika siswa memilih opsi ini">
                                            <span class="pct-group-label">Nilai:</span>
                                            <input
                                                type="number"
                                                name="questions[${qIndex}][options][${optIdx}][score_percentage]"
                                                class="answer-percentage-input"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                value="${pct}"
                                                placeholder="%"
                                                oninput="handlePercentageInputChange(this)"
                                            >
                                            <span class="pct-group-symbol">%</span>
                                        </div>
                                    </div>
                                `;
                            }).join('')}
                        </div>

                        {{-- JAWABAN SINGKAT --}}
                        <div class="short-answer-section" style="${selectedType === 'short_answer' ? 'display: block;' : 'display: none;'}">
                            <div class="question-answer-header">
                                <div>
                                    <h5>Kunci Jawaban Singkat</h5>
                                    <p>Tuliskan kunci jawaban yang diharapkan dari siswa.</p>
                                </div>
                            </div>

                            <div class="short-answer-list">
                                ${answersData.map((ans, aIdx) => `
                                    <div class="short-answer-option" style="${aIdx > 0 ? 'margin-top: 8px;' : ''}">
                                        <input
                                            type="text"
                                            name="questions[${qIndex}][answers][${aIdx}][text]"
                                            class="short-answer-text"
                                            value="${escapeHtml(ans.answer_text || '')}"
                                            placeholder="Tuliskan kunci jawaban..."
                                        >
                                        <input
                                            type="number"
                                            name="questions[${qIndex}][answers][${aIdx}][score_percentage]"
                                            class="short-answer-score"
                                            value="${ans.score_percentage !== undefined ? ans.score_percentage : 100}"
                                            min="0"
                                            max="100"
                                            placeholder="Poin %"
                                            style="width: 80px;"
                                        >
                                        ${aIdx > 0 ? `
                                            <button
                                                type="button"
                                                class="remove-answer-button"
                                                onclick="this.parentElement.remove()"
                                                title="Hapus alternatif ini"
                                            >×</button>
                                        ` : ''}
                                    </div>
                                `).join('')}
                            </div>

                            <button
                                type="button"
                                class="add-answer-button"
                                onclick="addShortAnswer(this, ${qIndex})"
                                style="margin-top: 10px;"
                            >
                                + Tambah Alternatif Jawaban
                            </button>
                        </div>
                    </div>
                </div>
            `;

            questionList.appendChild(questionCard);
            updateQuestionNumbers();
            updateQuestionCount();
            return questionCard;
        }

        function escapeHtml(text) {
            if (!text) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        /*
        |--------------------------------------------------------------------------
        | HAPUS SOAL
        |--------------------------------------------------------------------------
        */
        function removeQuestion(button) {
            const questionCard = button.closest('.question-editor-card');
            if (!questionCard) return;

            questionCard.remove();
            updateQuestionNumbers();
            updateQuestionCount();

            const questionList = document.getElementById('questionList');
            if (questionList.querySelectorAll('.question-editor-card').length === 0) {
                questionList.innerHTML = `
                    <div class="empty-question-state" id="emptyQuestionState">
                        <div class="empty-question-icon">?</div>
                        <h4>Belum ada soal</h4>
                        <p>Tambahkan soal pertama ke dalam bank soal ini.</p>
                    </div>
                `;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE NOMOR SOAL & JUMLAH SOAL
        |--------------------------------------------------------------------------
        */
        function updateQuestionNumbers() {
            const cards = document.querySelectorAll('.question-editor-card');
            cards.forEach((card, index) => {
                const number = card.querySelector('.question-number');
                if (number) {
                    number.textContent = `Soal ${index + 1}`;
                }
                card.id = `soal-${index + 1}`;
                card.dataset.displayNumber = index + 1;
            });
        }

        function updateQuestionCount() {
            const count = document.querySelectorAll('.question-editor-card').length;
            const countEl = document.getElementById('questionCount');
            if (countEl) {
                countEl.textContent = `${count} Soal`;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | GANTI JENIS SOAL
        |--------------------------------------------------------------------------
        */
        function changeQuestionType(select) {
            const card = select.closest('.question-editor-card');
            if (!card) return;

            const multipleChoice = card.querySelector('.multiple-choice-options');
            const shortAnswer = card.querySelector('.short-answer-section');
            const headerTitle = card.querySelector('.options-header-title');
            const headerDesc = card.querySelector('.options-header-desc');
            const val = select.value;

            if (val === 'short_answer') {
                if (multipleChoice) multipleChoice.style.display = 'none';
                if (shortAnswer) shortAnswer.style.display = 'block';

                card.querySelectorAll('.multiple-choice-options input[type="text"]').forEach(inp => {
                    inp.removeAttribute('required');
                });
            } else {
                if (multipleChoice) multipleChoice.style.display = 'block';
                if (shortAnswer) shortAnswer.style.display = 'none';

                const mcTexts = card.querySelectorAll('.multiple-choice-options input[type="text"]');
                if (mcTexts[0]) mcTexts[0].setAttribute('required', 'required');
                if (mcTexts[1]) mcTexts[1].setAttribute('required', 'required');

                const isMulti = (val === 'multiple_select');
                if (headerTitle) {
                    headerTitle.textContent = isMulti ? 'Pilihan Ganda Kompleks & Persentase Nilai' : 'Pilihan Jawaban & Persentase Nilai';
                }
                if (headerDesc) {
                    headerDesc.textContent = isMulti 
                        ? 'Centang semua jawaban yang benar (nilai otomatis terbagi proporsional), atau tentukan persentase nilai di sebelah kanan.' 
                        : 'Pilih tombol radio untuk jawaban 100% benar, atau sesuaikan nilai persentase di sebelah kanan.';
                }

                const allSelectors = card.querySelectorAll('.option-correct-selector');
                allSelectors.forEach(sel => {
                    sel.type = isMulti ? 'checkbox' : 'radio';
                    sel.title = isMulti ? 'Centang jika opsi ini benar' : 'Pilih sebagai kunci jawaban utama (100%)';
                });
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PILIHAN JAWABAN (RADIO / CHECKBOX & PERSENTASE)
        |--------------------------------------------------------------------------
        */
        function handleOptionSelectorChange(input) {
            if (input.type === 'radio') {
                handleRadioPercentageChange(input);
            } else {
                handleCheckboxPercentageChange(input);
            }
        }

        function handleRadioPercentageChange(radio) {
            const optionsContainer = radio.closest('.multiple-choice-options');
            if (!optionsContainer) return;

            const allOptions = optionsContainer.querySelectorAll('.answer-option');
            allOptions.forEach(opt => {
                const r = opt.querySelector('.option-correct-selector');
                const pct = opt.querySelector('.answer-percentage-input');
                if (pct) {
                    pct.value = (r && r.checked) ? 100 : 0;
                }
            });
        }

        function handleCheckboxPercentageChange(checkbox) {
            const optionsContainer = checkbox.closest('.multiple-choice-options');
            if (!optionsContainer) return;

            const allOptions = optionsContainer.querySelectorAll('.answer-option');
            const checkedOptions = Array.from(allOptions).filter(opt => {
                const cb = opt.querySelector('.option-correct-selector');
                return cb && cb.checked;
            });

            const checkedCount = checkedOptions.length;
            const splitPct = checkedCount > 0 ? Math.round((100 / checkedCount) * 100) / 100 : 0;

            allOptions.forEach(opt => {
                const cb = opt.querySelector('.option-correct-selector');
                const pctInput = opt.querySelector('.answer-percentage-input');
                if (pctInput) {
                    if (cb && cb.checked) {
                        pctInput.value = splitPct;
                    } else {
                        pctInput.value = 0;
                    }
                }
            });
        }

        function handlePercentageInputChange(pctInput) {
            const opt = pctInput.closest('.answer-option');
            if (!opt) return;
            const selector = opt.querySelector('.option-correct-selector');
            if (selector) {
                const val = parseFloat(pctInput.value) || 0;
                selector.checked = val > 0;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PREVIEW AUDIO FILE
        |--------------------------------------------------------------------------
        */
        function handleAudioPreview(input, qIndex) {
            const previewBox = document.getElementById(`audio-preview-${qIndex}`);
            if (!previewBox) return;

            const audioEl = previewBox.querySelector('audio');
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const fileUrl = URL.createObjectURL(file);
                audioEl.src = fileUrl;
                previewBox.style.display = 'block';
            } else {
                previewBox.style.display = 'none';
                if (audioEl) audioEl.src = '';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | TAMBAH JAWABAN SINGKAT ALTERNATIF
        |--------------------------------------------------------------------------
        */
        function addShortAnswer(button, qIndex) {
            const section = button.closest('.short-answer-section');
            if (!section) return;

            const list = section.querySelector('.short-answer-list');
            const currentAnswers = list.querySelectorAll('.short-answer-option').length;

            const answer = document.createElement('div');
            answer.className = 'short-answer-option';
            answer.style.marginTop = '8px';

            answer.innerHTML = `
                <input
                    type="text"
                    name="questions[${qIndex}][answers][${currentAnswers}][text]"
                    class="short-answer-text"
                    placeholder="Contoh alternatif jawaban..."
                >
                <input
                    type="number"
                    name="questions[${qIndex}][answers][${currentAnswers}][score_percentage]"
                    class="short-answer-score"
                    value="100"
                    min="0"
                    max="100"
                    placeholder="Poin %"
                    style="width: 80px;"
                >
                <button
                    type="button"
                    class="remove-answer-button"
                    onclick="this.parentElement.remove()"
                    title="Hapus alternatif ini"
                >
                    ×
                </button>
            `;

            list.appendChild(answer);
        }

        function focusOnQuestion(card) {
            if (!card) return;

            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            card.style.transition = 'box-shadow 0.4s ease, border-color 0.4s ease, transform 0.3s ease';
            card.style.borderColor = '#f2bd1d';
            card.style.boxShadow = '0 0 0 4px rgba(242, 189, 29, 0.45)';
            card.style.borderRadius = '12px';
            card.style.transform = 'scale(1.01)';
            setTimeout(() => {
                card.style.transform = 'none';
            }, 300);

            const textarea = card.querySelector('textarea');
            if (textarea) {
                textarea.focus();
                const val = textarea.value;
                textarea.value = '';
                textarea.value = val;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | EVENT INITIALIZATION
        |--------------------------------------------------------------------------
        */
        document.getElementById('addQuestionButton').addEventListener('click', () => {
            const newCard = addQuestion();
            focusOnQuestion(newCard);
        });

        document.addEventListener('DOMContentLoaded', function() {
            if (existingQuestionsData && existingQuestionsData.length > 0) {
                existingQuestionsData.forEach(q => addQuestion(q));
            } else {
                addQuestion();
            }

            const urlParams = new URLSearchParams(window.location.search);
            const isAddAction = urlParams.get('action') === 'add';
            const targetSoalNum = urlParams.get('soal');
            const targetQId = urlParams.get('question_id');
            const hash = window.location.hash;

            setTimeout(() => {
                let targetCard = null;

                if (isAddAction) {
                    targetCard = addQuestion();
                } else if (targetSoalNum) {
                    targetCard = document.getElementById('soal-' + targetSoalNum);
                } else if (targetQId) {
                    targetCard = document.querySelector(`[data-question-id="${targetQId}"]`);
                } else if (hash && hash.startsWith('#soal-')) {
                    targetCard = document.querySelector(hash);
                }

                if (targetCard) {
                    focusOnQuestion(targetCard);
                }
            }, 250);
        });
    </script>
@endpush
