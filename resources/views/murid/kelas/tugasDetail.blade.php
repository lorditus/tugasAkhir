@extends('layouts.appMurid')

@section('title', $task['title'] . ' - Germ.id')
@section('page-title', 'Pengumpulan Tugas')

@section('content')
@php
    $submissionWasLate = !empty($mySubmission)
        && !empty($task['deadline'])
        && !empty($mySubmission['submitted_at'])
        && \Carbon\Carbon::parse($mySubmission['submitted_at'])->gt(\Carbon\Carbon::parse($task['deadline']));
    $allowedTypesLabel = !empty($task->allowed_types_array)
        ? implode(', ', $task->allowed_types_array)
        : 'PDF, DOCX';
    $maxFileSizeLabel = ($task->max_file_size_mb ?: 10) . ' MB';
    $sampleExt = $task->allowed_extensions_array[0] ?? 'pdf';
@endphp

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <span class="fw-semibold">{{ session('success') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span class="fw-semibold">{{ session('error') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (isset($errors) && $errors->any())
    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 12px; margin-bottom: 24px;">
        <strong style="display:block; margin-bottom:6px;">Gagal mengumpulkan tugas:</strong>
        <ul style="margin:0; padding-left:20px;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="murid-dashboard kl-page">

    <a href="{{ route('murid.kelas.kelasDetail', $kelasId) }}" class="kl-back" style="display:inline-flex;align-items:center;gap:6px;text-decoration:none;font-weight:600;color:#4b5563;margin-bottom:20px;">
        <i class="bi bi-arrow-left"></i> Kembali ke kelas
    </a>

    {{-- HERO HEADER --}}
    <header class="kl-hero" style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:28px;margin-bottom:28px;">
        <span class="kl-eyebrow" style="font-size:12px;font-weight:700;color:#9ca3af;letter-spacing:.08em;text-transform:uppercase;">
            PENUGASAN KELAS · {{ $task['badge'] ?? 'TUGAS' }}
        </span>
        <div class="kl-hero-main" style="display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin-top:8px;">
            <div>
                <h2 style="font-size:26px;font-weight:700;color:#111827;margin:0 0 6px;">{{ $task['title'] }}</h2>
                <p style="margin:0;font-size:15px;color:#6b7280;">{{ $kelas['nama'] ?? $kelas['name'] }}</p>
            </div>
            <div class="kl-hero-icon" style="font-size:28px;background:#fef2f2;color:#A62103;border-radius:14px;width:56px;height:56px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-clipboard-check"></i>
            </div>
        </div>
        <div class="kl-meta" style="display:flex;flex-wrap:wrap;gap:18px;margin-top:20px;padding-top:16px;border-top:1px solid #f3f4f6;font-size:13.5px;color:#4b5563;">
            <span><i class="bi bi-person-workspace me-1"></i> {{ $kelas['pengajar'] ?? 'Guru Bahasa Jerman' }}</span>
            <span style="color:#A62103;font-weight:600;"><i class="bi bi-clock me-1"></i> Tenggat: {{ $task['deadline'] }}</span>
            <span><i class="bi bi-award me-1"></i> Nilai Maksimal: <strong>{{ $task['total_points'] ?? 100 }} Poin</strong></span>
            <span><i class="bi bi-folder me-1"></i> Format: {{ $allowedTypesLabel }}</span>
            <span><i class="bi bi-hdd me-1"></i> Ukuran Maks: {{ $maxFileSizeLabel }}</span>
        </div>
    </header>

    {{-- TWO COLUMN LAYOUT --}}
    <div class="kl-layout">

        {{-- MAIN COLUMN --}}
        <main class="kl-main" style="display:flex;flex-direction:column;gap:24px;">

            {{-- INSTRUKSI TUGAS --}}
            <section style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:24px;">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                    <span style="font-size:20px;"><i class="bi bi-info-circle-fill icon-theme-gold"></i></span>
                    <h3 style="margin:0;font-size:17px;font-weight:700;color:#111827;">Petunjuk & Deskripsi Tugas</h3>
                </div>
                <div style="font-size:14.5px;color:#374151;line-height:1.65;white-space:pre-line;">
                    {{ $task['description'] }}
                </div>

                <div style="margin-top:20px;padding:14px 16px;background:#f8fafc;border-left:4px solid #3b82f6;border-radius:6px;font-size:13.5px;color:#475569;">
                    <strong>Ketentuan Pengerjaan:</strong>
                    <ul style="margin:6px 0 0 18px;padding:0;">
                        <li>Pastikan berkas jawaban sesuai format yang ditentukan (<strong>{{ $allowedTypesLabel }}</strong>).</li>
                        <li>Ukuran berkas tidak melebihi batas maksimal <strong>{{ $maxFileSizeLabel }}</strong>.</li>
                        <li>Periksa kembali kelengkapan tugas sebelum menekan tombol <strong>Kumpulkan Tugas</strong>.</li>
                    </ul>
                </div>
            </section>

            {{-- STATUS & PENGUMPULAN --}}
            @if (!empty($mySubmission))
                {{-- SUDAH DIKUMPULKAN --}}
                <section style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:24px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
                        <h3 style="margin:0;font-size:17px;font-weight:700;color:#111827;">Berkas yang Dikumpulkan</h3>
                        @if ($submissionWasLate)
                            <span style="background:#fff7ed;color:#c2410c;padding:5px 12px;border-radius:20px;font-size:12.5px;font-weight:700;">
                                <i class="bi bi-clock-history me-1"></i> Dikumpulkan Terlambat
                                @if ($mySubmission['status'] === 'graded') · Sudah Dinilai @endif
                            </span>
                        @elseif ($mySubmission['status'] === 'graded')
                            <span style="background:#dcfce7;color:#15803d;padding:5px 12px;border-radius:20px;font-size:12.5px;font-weight:700;">
                                <i class="bi bi-check-circle-fill me-1"></i> Sudah Dinilai: {{ $mySubmission['score'] }}/{{ $task['total_points'] ?? 100 }}
                            </span>
                        @else
                            <span style="background:#fff7d9;color:#591202;padding:5px 12px;border-radius:20px;font-size:12.5px;font-weight:700;">
                                <i class="bi bi-hourglass-split me-1"></i> Menunggu Penilaian Guru
                            </span>
                        @endif
                    </div>

                    {{-- FILE PREVIEW CARD --}}
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px;background:#f9fafb;border:1.5px solid #e5e7eb;border-radius:12px;">
                        <div style="display:flex;align-items:center;gap:14px;">
                            <div style="width:44px;height:44px;background:#fef2f2;color:#A62103;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div>
                                <strong style="display:block;font-size:14px;color:#111827;">{{ $mySubmission['file_name'] }}</strong>
                                <small style="color:#6b7280;font-size:12.5px;">{{ $mySubmission['file_size'] }} · Diunggah pada {{ $mySubmission['submitted_at'] }}</small>
                            </div>
                        </div>

                        <a href="{{ asset('storage/' . $mySubmission['file_path']) }}"
                           download="{{ $mySubmission['file_name'] }}"
                           style="background:#fff;border:1px solid #d1d5db;padding:7px 14px;border-radius:8px;font-size:13px;font-weight:600;color:#374151;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                            <i class="bi bi-download"></i> Unduh Berkas
                        </a>
                    </div>

                    @if (!empty($mySubmission['student_note']))
                        <div style="margin-top:16px;padding:12px 14px;background:#f3f4f6;border-radius:8px;font-size:13px;color:#4b5563;">
                            <strong>Catatan Kamu:</strong>
                            <p style="margin:4px 0 0;">{{ $mySubmission['student_note'] }}</p>
                        </div>
                    @endif

                    {{-- FEEDBACK GURU JIKA SUDAH DINILAI --}}
                    @if ($mySubmission['status'] === 'graded')
                        <div style="margin-top:20px;padding:18px;background:#f0fdf4;border:1.5px solid #86efac;border-radius:12px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <strong style="font-size:15px;color:#166534;"><i class="bi bi-chat-left-text me-1"></i> Evaluasi & Nilai dari Guru:</strong>
                                <span style="font-size:24px;font-weight:800;color:#15803d;">
                                    {{ $mySubmission['score'] }} <span style="font-size:14px;font-weight:600;color:#166534;">/ {{ $task['total_points'] ?? 100 }}</span>
                                </span>
                            </div>
                            <p style="margin:0;font-size:14px;color:#14532d;line-height:1.5;">
                                {{ $mySubmission['feedback'] ?? 'Tidak ada catatan khusus. Pengerjaan tugas sudah baik.' }}
                            </p>
                        </div>
                    @endif

                    {{-- OPSI GANTI / REVISI TUGAS --}}
                    <div style="margin-top:24px;padding-top:18px;border-top:1px dashed #e5e7eb;">
                        <button type="button" onclick="document.getElementById('revisiForm').style.display = document.getElementById('revisiForm').style.display === 'none' ? 'block' : 'none';"
                                style="background:none;border:none;color:#2563eb;font-weight:600;font-size:13.5px;cursor:pointer;padding:0;">
                            <i class="bi bi-arrow-repeat me-1"></i> Ingin mengganti berkas yang sudah dikumpulkan?
                        </button>

                        <div id="revisiForm" style="display:none;margin-top:16px;">
                            <form action="{{ route('murid.kelas.tugas.kumpulkan', ['id' => $kelasId, 'tugasId' => $task['id']]) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div style="display:flex;flex-direction:column;gap:12px;">
                                    <input type="file" name="file" accept="{{ implode(',', array_map(fn ($extension) => '.' . $extension, $task->allowed_extensions_array)) }}" required style="font-size:13px;">
                                    <input type="text" name="notes" placeholder="Catatan revisi (opsional)" style="padding:8px 12px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:13.5px;">
                                    <div>
                                        <button type="submit" style="background:#252a34;color:#fff;border:none;padding:9px 18px;border-radius:8px;font-size:13.5px;font-weight:600;cursor:pointer;">
                                            Unggah Berkas Baru
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            @else
                {{-- BELUM MENGUMPULKAN --}}
                <section style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:24px;">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">
                        <span style="font-size:20px;"><i class="bi bi-upload icon-theme-brown"></i></span>
                        <h3 style="margin:0;font-size:17px;font-weight:700;color:#111827;">Unggah Jawaban Tugas</h3>
                    </div>

                    <form action="{{ route('murid.kelas.tugas.kumpulkan', ['id' => $kelasId, 'tugasId' => $task['id']]) }}" method="POST" enctype="multipart/form-data" id="uploadTaskForm">
                        @csrf

                        {{-- DROPZONE AREA --}}
                        <div id="dropZone" style="border:2px dashed #cbd5e1;border-radius:14px;padding:36px 20px;text-align:center;background:#f8fafc;cursor:pointer;transition:border-color .2s, background .2s;"
                             onclick="document.getElementById('taskFileInput').click()">
                            <input type="file" name="file" id="taskFileInput" accept="{{ implode(',', array_map(fn ($extension) => '.' . $extension, $task->allowed_extensions_array)) }}" style="display:none;" onchange="handleFileSelected(this)">
                            
                            <div style="font-size:40px;margin-bottom:10px;"><i class="bi bi-cloud-arrow-up icon-theme-gold"></i></div>
                            <strong style="display:block;font-size:15px;color:#1e293b;margin-bottom:4px;">
                                Klik untuk memilih file atau tarik berkas ke sini
                            </strong>
                            <p style="margin:0;font-size:13px;color:#64748b;">
                                Format yang didukung: {{ $allowedTypesLabel }} (Maks. {{ $maxFileSizeLabel }})
                            </p>

                            {{-- FILE SELECTED PREVIEW --}}
                            <div id="fileInfoBox" style="display:none;margin-top:16px;padding:12px 16px;background:#fff;border:1.5px solid #22c55e;border-radius:10px;display:none;align-items:center;justify-content:space-between;max-width:400px;margin-left:auto;margin-right:auto;">
                                <div style="display:flex;align-items:center;gap:10px;text-align:left;">
                                    <span style="font-size:20px;"><i class="bi bi-file-earmark-check icon-theme-brown"></i></span>
                                    <div>
                                        <strong id="selectedFileName" style="display:block;font-size:13.5px;color:#111827;"></strong>
                                        <small id="selectedFileSize" style="color:#6b7280;font-size:12px;"></small>
                                    </div>
                                </div>
                                <span style="color:#16a34a;font-weight:700;font-size:13px;"><i class="bi bi-check-lg me-1"></i> Siap diunggah</span>
                            </div>
                        </div>

                        {{-- STUDENT NOTES --}}
                        <div style="margin-top:20px;">
                            <label for="studentNotes" style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#374151;">
                                Catatan untuk Guru (Opsional)
                            </label>
                            <textarea id="studentNotes" name="notes" rows="3" placeholder="Tuliskan catatan tambahan terkait tugasmu jika ada..."
                                      style="width:100%;box-sizing:border-box;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:14px;font-family:inherit;resize:vertical;"></textarea>
                        </div>

                        {{-- SUBMIT BUTTON --}}
                        <div style="margin-top:24px;display:flex;justify-content:flex-end;">
                            <button type="submit" id="btnSubmitTask" style="background:#0D090B;color:#fff;border:none;border-radius:10px;padding:14px 28px;font-size:14.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:background .18s;">
                                <i class="bi bi-send-fill"></i> Kumpulkan Tugas
                            </button>
                        </div>
                    </form>
                </section>
            @endif

        </main>

        {{-- SIDEBAR --}}
        <aside class="kl-sidebar" style="display:flex;flex-direction:column;gap:20px;">

            <section style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:22px;">
                <span style="font-size:11px;font-weight:700;letter-spacing:.08em;color:#9ca3af;text-transform:uppercase;display:block;margin-bottom:8px;">
                    STATUS PENGERJAAN
                </span>
                <h3 style="margin:0 0 16px;font-size:18px;font-weight:700;color:#111827;">Tugas Kamu</h3>

                <div style="display:flex;flex-direction:column;gap:12px;font-size:13.5px;">
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid #f3f4f6;">
                        <span style="color:#6b7280;">Status</span>
                        @if (!empty($mySubmission))
                            <strong style="color:{{ $submissionWasLate ? '#c2410c' : ($mySubmission['status'] === 'graded' ? '#15803d' : '#0284c7') }};">
                                {{ $submissionWasLate ? 'Dikumpulkan Terlambat' : ($mySubmission['status'] === 'graded' ? 'Sudah Dinilai' : 'Sudah Dikumpulkan') }}
                            </strong>
                        @else
                            <strong style="color:#eab308;">Belum Mengumpulkan</strong>
                        @endif
                    </div>

                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid #f3f4f6;">
                        <span style="color:#6b7280;">Nilai Maksimal</span>
                        <strong>{{ $task['total_points'] ?? 100 }} Poin</strong>
                    </div>

                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid #f3f4f6;">
                        <span style="color:#6b7280;">Tenggat</span>
                        <strong style="color:#b91c1c;text-align:right;">{{ $task['deadline'] }}</strong>
                    </div>

                    @if (!empty($mySubmission) && $mySubmission['status'] === 'graded')
                        <div style="display:flex;justify-content:space-between;padding-top:4px;">
                            <span style="color:#6b7280;">Nilai Akhir</span>
                            <strong style="font-size:16px;color:#16a34a;">{{ $mySubmission['score'] }} / {{ $task['total_points'] ?? 100 }}</strong>
                        </div>
                    @endif
                </div>
            </section>

            <section style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:22px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                    <span style="font-size:20px;">💡</span>
                    <h3 style="margin:0;font-size:16px;font-weight:700;color:#111827;">Tips Pengumpulan</h3>
                </div>
                <p style="margin:0;font-size:13.5px;color:#4b5563;line-height:1.55;">
                    Pastikan nama berkas mencantumkan namamu dan judul tugas, misalnya:
                    <br><code style="background:#f1f5f9;padding:2px 6px;border-radius:4px;font-size:12px;color:#0f172a;">Tugas1_BudiSantoso.{{ $sampleExt }}</code>.
                </p>
                <div style="margin-top:14px;">
                    <a href="{{ route('murid.kelas.kelasDetail', $kelasId) }}" style="font-size:13px;font-weight:600;color:#2563eb;text-decoration:none;">
                        Kembali ke materi kelas →
                    </a>
                </div>
            </section>

        </aside>

    </div>

</div>

@endsection

@push('scripts')
<script>
function handleFileSelected(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        document.getElementById('selectedFileName').textContent = file.name;
        document.getElementById('selectedFileSize').textContent = formatBytes(file.size);
        const box = document.getElementById('fileInfoBox');
        box.style.display = 'flex';
    }
}

function formatBytes(bytes) {
    if (bytes < 1024) return bytes + ' B';
    else if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
    else return (bytes / 1048576).toFixed(1) + ' MB';
}

// Drag & drop handling
const dropZone = document.getElementById('dropZone');
if (dropZone) {
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.style.borderColor = '#d8bd45';
            dropZone.style.background = '#fefce8';
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.style.borderColor = '#cbd5e1';
            dropZone.style.background = '#f8fafc';
        }, false);
    });

    dropZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            document.getElementById('taskFileInput').files = files;
            handleFileSelected(document.getElementById('taskFileInput'));
        }
    }, false);
}
</script>
@endpush
