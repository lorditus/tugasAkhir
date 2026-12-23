@extends('layouts.app')

@section('title', 'Daftar Pengumpulan: ' . $task->title)
@section('page-title', 'Pengumpulan Tugas')

@section('content')

@if (session('success'))
    <div class="ts-alert-success">
        <div class="ts-alert-content">
            <span class="ts-alert-icon"><i class="bi bi-check-circle-fill"></i></span>
            <span class="ts-alert-msg">{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="ts-alert-close">×</button>
    </div>
@endif

<div class="ts-table-page">

    {{-- TOP NAVIGATION --}}
    <div class="ts-nav-row">
        <a href="{{ route('guru.kelas.detail', $class->id) }}" class="ts-btn-back">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke Kelas {{ $class->name }}</span>
        </a>
    </div>

    {{-- HEADER CARD INFO --}}
    <div class="ts-info-card">
        <div class="ts-info-meta-row">
            <span class="ts-badge ts-badge-class">{{ $class->name }}</span>
            <span class="ts-badge ts-badge-level">Level {{ $class->level ?? 'A1' }}</span>
            <span class="ts-badge ts-badge-deadline">
                <i class="bi bi-calendar-event me-1"></i> Tenggat: {{ $task->deadline ? date('d M Y, H:i', strtotime($task->deadline)) : 'Tidak Ada Tenggat' }}
            </span>
            <span class="ts-badge ts-badge-pts">
                <i class="bi bi-award me-1"></i> Nilai Maksimal: {{ round($task->max_points ?: 100) }} Poin
            </span>
            <span class="ts-badge ts-badge-fmt">
                <i class="bi bi-paperclip me-1"></i> Format: {{ $task->allowed_file_types ?: 'Semua Berkas' }}
            </span>
        </div>

        <h1 class="ts-title">{{ $task->title }}</h1>

        @if(!empty($task->description))
            <div class="ts-instruction-box">
                <strong>Instruksi Tugas:</strong>
                <p>{!! nl2br(e($task->description)) !!}</p>
            </div>
        @endif
    </div>

    {{-- STATS OVERVIEW --}}
    <div class="ts-stats-bar">
        <div class="ts-stat-box">
            <span class="ts-stat-lbl">Total Murid</span>
            <strong class="ts-stat-val">{{ $totalStudents }}</strong>
            <span class="ts-stat-sub">Siswa terdaftar aktif</span>
        </div>
        <div class="ts-stat-box">
            <span class="ts-stat-lbl">Sudah Mengumpulkan</span>
            <strong class="ts-stat-val val-blue">{{ $submittedCount }}</strong>
            <span class="ts-stat-sub">{{ $totalStudents > 0 ? round(($submittedCount / $totalStudents) * 100) : 0 }}% anggota</span>
        </div>
        <div class="ts-stat-box">
            <span class="ts-stat-lbl">Belum Mengumpulkan</span>
            <strong class="ts-stat-val val-orange">{{ $unsubmittedCount }}</strong>
            <span class="ts-stat-sub">Menunggu berkas</span>
        </div>
        <div class="ts-stat-box">
            <span class="ts-stat-lbl">Sudah Dinilai</span>
            <strong class="ts-stat-val val-green">{{ $gradedCount }}</strong>
            <span class="ts-stat-sub">{{ $submittedCount > 0 ? round(($gradedCount / $submittedCount) * 100) : 0 }}% selesai</span>
        </div>
    </div>

    {{-- TABLE WRAPPER CARD --}}
    <div class="ts-table-card">
        
        {{-- TABLE TOOLBAR --}}
        <div class="ts-table-toolbar">
            <div class="ts-search-box">
                <span><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="tsSearchInput" placeholder="Cari nama atau username murid...">
            </div>

            <div class="ts-filter-pills">
                <button type="button" class="ts-filter-btn active" data-filter="all">
                    Semua ({{ $totalStudents }})
                </button>
                <button type="button" class="ts-filter-btn" data-filter="submitted">
                    Sudah Mengumpulkan ({{ $submittedCount }})
                </button>
                <button type="button" class="ts-filter-btn" data-filter="unsubmitted">
                    Belum Mengumpulkan ({{ $unsubmittedCount }})
                </button>
                <button type="button" class="ts-filter-btn" data-filter="need-grading">
                    Perlu Dinilai ({{ $needGradingCount }})
                </button>
            </div>
        </div>

        {{-- DATA TABLE --}}
        <div class="ts-table-responsive">
            <table class="ts-data-table" id="tsStudentsTable">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th>Nama Murid</th>
                        <th style="width: 170px;">Status</th>
                        <th style="width: 160px;">Waktu Unggah</th>
                        <th style="width: 220px;">Berkas Jawaban</th>
                        <th style="width: 150px; text-align: center;">Nilai</th>
                        <th style="width: 160px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $index => $item)
                        @php
                            $student = $item['student'];
                            $sub = $item['submission'];
                            $isSubmitted = !empty($sub);
                            $isGraded = $isSubmitted && $sub->isGraded();
                            $studentName = $student->studentProfile->full_name ?? $student->username;
                            $initial = strtoupper(substr($studentName, 0, 2));

                            $rowFilter = 'unsubmitted';
                            if ($isSubmitted) {
                                $rowFilter = $isGraded ? 'graded' : 'need-grading';
                            }
                        @endphp

                        <tr class="ts-table-row" data-filter="{{ $rowFilter }}" data-is-submitted="{{ $isSubmitted ? 'true' : 'false' }}">
                            {{-- 1. NO --}}
                            <td style="text-align: center; color: #6b7280; font-weight: 600;">
                                {{ $loop->iteration }}
                            </td>

                            {{-- 2. NAMA MURID --}}
                            <td>
                                <div class="ts-user-cell">
                                    <div class="ts-user-avatar">
                                        @if(!empty($student->studentProfile->photo))
                                            <img src="{{ asset('storage/' . $student->studentProfile->photo) }}" alt="{{ $studentName }}">
                                        @else
                                            <span>{{ $initial }}</span>
                                        @endif
                                    </div>
                                    <div class="ts-user-meta">
                                        <strong class="ts-user-name">{{ $studentName }}</strong>
                                        <span class="ts-user-handle">&#64;{{ $student->username }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- 3. STATUS --}}
                            <td>
                                @if ($isSubmitted)
                                    @php
                                        $wasLate = $sub->status === 'late' || ($sub->submitted_at && $task->deadline && $sub->submitted_at->gt($task->deadline));
                                    @endphp
                                    @if ($wasLate)
                                        <span class="ts-badge-status status-late">Terlambat</span>
                                    @else
                                        <span class="ts-badge-status status-submitted"><i class="bi bi-check-lg me-1"></i> Dikumpulkan</span>
                                    @endif
                                @else
                                    <span class="ts-badge-status status-unsubmitted"><i class="bi bi-x-lg me-1"></i> Belum Ada</span>
                                @endif
                            </td>

                            {{-- 4. WAKTU UNGGAH --}}
                            <td>
                                @if ($isSubmitted && $sub->submitted_at)
                                    <div class="ts-time-cell">
                                        <strong>{{ $sub->submitted_at->format('d/m/Y') }}</strong>
                                        <small>{{ $sub->submitted_at->format('H:i') }} WIB</small>
                                    </div>
                                @else
                                    <span class="ts-muted-dash">-</span>
                                @endif
                            </td>

                            {{-- 5. BERKAS JAWABAN --}}
                            <td>
                                @if ($isSubmitted)
                                    @php
                                        $ext = strtoupper(pathinfo($sub->file_name ?? $sub->file_path, PATHINFO_EXTENSION) ?: 'FILE');
                                        $fileUrl = asset('storage/' . $sub->file_path);
                                    @endphp
                                    <div class="ts-file-cell">
                                        <span class="ts-file-badge">{{ $ext }}</span>
                                        <a href="{{ $fileUrl }}" target="_blank" download="{{ $sub->file_name }}" class="ts-file-link" title="{{ $sub->file_name }}">
                                            {{ $sub->file_name }}
                                        </a>
                                    </div>
                                @else
                                    <span class="ts-muted-dash">-</span>
                                @endif
                            </td>

                            {{-- 6. NILAI --}}
                            <td style="text-align: center;">
                                @if ($isSubmitted)
                                    @if ($isGraded)
                                        <span class="ts-score-display is-scored">
                                            <strong>{{ round($sub->score) }}</strong> / {{ round($task->max_points ?: 100) }}
                                        </span>
                                    @else
                                        <span class="ts-score-display is-pending">
                                            Belum Dinilai
                                        </span>
                                    @endif
                                @else
                                    <span class="ts-muted-dash">-</span>
                                @endif
                            </td>

                            {{-- 7. AKSI --}}
                            <td style="text-align: center;">
                                @if ($isSubmitted)
                                    <button type="button" 
                                            class="ts-btn-action {{ $isGraded ? 'btn-edit-grade' : 'btn-grade' }}"
                                            onclick="openGradingModal({{ json_encode([
                                                'student_id'       => $student->id,
                                                'student_name'     => $studentName,
                                                'username'         => $student->username,
                                                'file_name'        => $sub->file_name,
                                                'file_url'         => asset('storage/' . $sub->file_path),
                                                'file_size'        => $sub->file_size ? number_format($sub->file_size / 1024, 1) . ' KB' : '-',
                                                'submitted_at'     => $sub->submitted_at ? $sub->submitted_at->translatedFormat('d M Y, H:i') : '-',
                                                'student_notes'    => $sub->student_notes ?? '',
                                                'score'            => $sub->score !== null ? round($sub->score) : '',
                                                'teacher_feedback' => $sub->teacher_feedback ?? '',
                                                'max_points'       => round($task->max_points ?: 100),
                                                'is_graded'        => $isGraded,
                                            ]) }})">
                                        {{ $isGraded ? 'Ubah Nilai' : 'Periksa & Nilai' }}
                                    </button>
                                @else
                                    <span class="ts-btn-disabled">
                                        Belum Ada Berkas
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 32px; color: #6b7280;">
                                Belum ada siswa yang terdaftar di kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

{{-- MODAL PERIKSA & INPUT NILAI --}}
<div class="ts-modal-overlay" id="gradingModal" onclick="closeModalOnBackdrop(event)">
    <div class="ts-modal-box">
        <div class="ts-modal-header">
            <div>
                <h3 class="ts-modal-title">Periksa & Berikan Nilai</h3>
                <span class="ts-modal-sub" id="modalStudentName">Siswa</span>
            </div>
            <button type="button" class="ts-modal-close" onclick="closeGradingModal()">×</button>
        </div>

        <form action="{{ route('guru.kelas.tugas.nilai', ['id' => $class->id, 'tugasId' => $task->id]) }}" method="POST" id="modalGradingForm">
            @csrf
            <input type="hidden" name="student_id" id="modalStudentId" value="">

            <div class="ts-modal-body">
                {{-- DETAIL BERKAS MURID --}}
                <div class="ts-modal-section">
                    <label class="ts-modal-section-label">Berkas yang Dikumpulkan Murid:</label>
                    <div class="ts-modal-file-card">
                        <div class="ts-modal-file-icon"><i class="bi bi-file-earmark-text icon-theme-brown"></i></div>
                        <div class="ts-modal-file-info">
                            <strong id="modalFileName">-</strong>
                            <small id="modalFileMeta">-</small>
                        </div>
                        <a href="#" target="_blank" download id="modalFileDownloadBtn" class="ts-modal-download-btn">
                            <i class="bi bi-download me-1"></i> Unduh Berkas
                        </a>
                    </div>

                    <div id="modalNotesWrap" style="display: none; margin-top: 10px;">
                        <span style="font-size: 12px; font-weight: 700; color: #4b5563;">Catatan dari Murid:</span>
                        <div class="ts-modal-notes-box" id="modalStudentNotes"></div>
                    </div>
                </div>

                {{-- INPUT NILAI & FEEDBACK --}}
                <div class="ts-modal-section" style="margin-top: 18px; padding-top: 16px; border-top: 1px solid #e5e7eb;">
                    <div class="ts-modal-form-group">
                        <label for="modalScoreInput" class="ts-modal-section-label">
                            Nilai Siswa (Skala 0 – <span id="modalMaxPointsLabel">100</span>) <span style="color: #ef4444;">*</span>:
                        </label>
                        <div class="ts-modal-score-row">
                            <input type="number" 
                                   name="score" 
                                   id="modalScoreInput" 
                                   min="0" 
                                   max="{{ round($task->max_points ?: 100) }}" 
                                   required 
                                   placeholder="0"
                                   class="ts-modal-score-input">
                            <span class="ts-modal-score-denom">/ <span id="modalMaxPointsDenom">100</span> Poin</span>
                        </div>
                    </div>

                    <div class="ts-modal-form-group" style="margin-top: 14px;">
                        <label for="modalFeedbackInput" class="ts-modal-section-label">
                            Catatan & Umpan Balik Guru (Opsional):
                        </label>
                        <textarea name="teacher_feedback" 
                                  id="modalFeedbackInput" 
                                  rows="3" 
                                  placeholder="Tuliskan saran, catatan koreksi, atau apresiasi untuk murid ini..."
                                  class="ts-modal-textarea"></textarea>
                    </div>
                </div>
            </div>

            <div class="ts-modal-footer">
                <button type="button" class="ts-modal-btn-cancel" onclick="closeGradingModal()">Batal</button>
                <button type="submit" class="ts-modal-btn-save" id="modalSaveBtn">Simpan Nilai</button>
            </div>
        </form>
    </div>
</div>

<style>
/* =========================================================
   TABLE VIEW FOR PENGUMPULAN TUGAS
   ========================================================= */
.ts-table-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
    width: 100%;
    box-sizing: border-box;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    color: #1f2937;
}

/* Alert */
.ts-alert-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    padding: 12px 18px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ts-alert-content {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    font-weight: 600;
}
.ts-alert-close {
    background: transparent;
    border: none;
    font-size: 18px;
    cursor: pointer;
    color: #065f46;
}

/* Back Button */
.ts-nav-row {
    display: flex;
    align-items: center;
}
.ts-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #4b5563;
    background: #fff;
    border: 1px solid #e5e7eb;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
}
.ts-btn-back:hover {
    background: #f9fafb;
    color: #111827;
    border-color: #d1d5db;
}

/* Info Card */
.ts-info-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 22px 26px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
}
.ts-info-meta-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}
.ts-badge {
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 14px;
}
.ts-badge-class { background: #e0f2fe; color: #0369a1; }
.ts-badge-level { background: #fef3c7; color: #b45309; }
.ts-badge-deadline { background: #fee2e2; color: #dc2626; }
.ts-badge-pts { background: #ecfdf5; color: #047857; }
.ts-badge-fmt { background: #f1f5f9; color: #475569; }
.ts-title {
    margin: 0 0 10px;
    font-size: 24px;
    font-weight: 800;
    color: #111827;
    line-height: 1.3;
}
.ts-instruction-box {
    background: #f9fafb;
    border-left: 4px solid #f2bd1d;
    padding: 10px 14px;
    border-radius: 4px;
    font-size: 13px;
    color: #4b5563;
    line-height: 1.6;
}
.ts-instruction-box strong {
    display: block;
    color: #111827;
    margin-bottom: 2px;
}
.ts-instruction-box p {
    margin: 0;
}

/* Stats */
.ts-stats-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}
.ts-stat-box {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
}
.ts-stat-lbl {
    font-size: 11px;
    font-weight: 700;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.ts-stat-val {
    font-size: 26px;
    font-weight: 800;
    color: #111827;
    margin: 4px 0 2px;
}
.ts-stat-val.val-blue { color: #2563eb; }
.ts-stat-val.val-orange { color: #ea580c; }
.ts-stat-val.val-green { color: #16a34a; }
.ts-stat-sub {
    font-size: 11.5px;
    color: #9ca3af;
}

/* Table Card */
.ts-table-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.03);
    overflow: hidden;
}

/* Toolbar */
.ts-table-toolbar {
    padding: 18px 22px;
    border-bottom: 1px solid #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    background: #fafbfc;
}
.ts-search-box {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 7px 12px;
    width: 280px;
}
.ts-search-box input {
    border: none;
    outline: none;
    width: 100%;
    font-size: 13px;
    font-family: inherit;
}
.ts-filter-pills {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.ts-filter-btn {
    background: #fff;
    border: 1px solid #d1d5db;
    color: #4b5563;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}
.ts-filter-btn:hover {
    background: #f3f4f6;
    color: #111827;
}
.ts-filter-btn.active {
    background: #111827;
    border-color: #111827;
    color: #fff;
}

/* Table */
.ts-table-responsive {
    overflow-x: auto;
    width: 100%;
}
.ts-data-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
}
.ts-data-table th {
    background: #f9fafb;
    padding: 12px 16px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: #4b5563;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border-bottom: 1px solid #e5e7eb;
}
.ts-data-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}
.ts-table-row:hover {
    background: #f8fafc;
}
.ts-table-row:last-child td {
    border-bottom: none;
}

/* User Cell */
.ts-user-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}
.ts-user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #e2e8f0;
    color: #334155;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    overflow: hidden;
    flex-shrink: 0;
}
.ts-user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.ts-user-meta {
    display: flex;
    flex-direction: column;
}
.ts-user-name {
    font-size: 13.5px;
    color: #111827;
}
.ts-user-handle {
    font-size: 11.5px;
    color: #6b7280;
}

/* Badges */
.ts-badge-status {
    display: inline-block;
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 12px;
    white-space: nowrap;
}
.status-submitted { background: #dcfce7; color: #15803d; }
.status-late { background: #ffedd5; color: #c2410c; }
.status-unsubmitted { background: #f3f4f6; color: #6b7280; }

.ts-time-cell {
    display: flex;
    flex-direction: column;
    font-size: 12.5px;
}
.ts-time-cell strong { color: #111827; }
.ts-time-cell small { color: #6b7280; }

.ts-file-cell {
    display: flex;
    align-items: center;
    gap: 8px;
    max-width: 200px;
}
.ts-file-badge {
    background: #fee2e2;
    color: #dc2626;
    font-size: 10px;
    font-weight: 800;
    padding: 3px 6px;
    border-radius: 4px;
    flex-shrink: 0;
}
.ts-file-link {
    color: #2563eb;
    text-decoration: none;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}
.ts-file-link:hover {
    text-decoration: underline;
}

.ts-score-display {
    display: inline-block;
    font-size: 13px;
    font-weight: 600;
}
.ts-score-display.is-scored {
    color: #15803d;
    background: #f0fdf4;
    padding: 3px 10px;
    border-radius: 12px;
    border: 1px solid #bbf7d0;
}
.ts-score-display.is-pending {
    color: #b45309;
    background: #fef3c7;
    padding: 3px 10px;
    border-radius: 12px;
}

.ts-btn-action {
    border: none;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
    white-space: nowrap;
}
.btn-grade {
    background: #111827;
    color: #fff;
}
.btn-grade:hover {
    background: #374151;
}
.btn-edit-grade {
    background: #f3f4f6;
    border: 1px solid #d1d5db;
    color: #374151;
}
.btn-edit-grade:hover {
    background: #e5e7eb;
    color: #111827;
}

.ts-btn-disabled {
    font-size: 11.5px;
    color: #9ca3af;
    background: #f9fafb;
    padding: 5px 10px;
    border-radius: 6px;
    border: 1px solid #f3f4f6;
    display: inline-block;
}
.ts-muted-dash {
    color: #9ca3af;
}

/* =========================================================
   MODAL PERIKSA & INPUT NILAI
   ========================================================= */
.ts-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.45);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    backdrop-filter: blur(2px);
    padding: 20px;
    box-sizing: border-box;
}
.ts-modal-overlay.active {
    display: flex;
}
.ts-modal-box {
    background: #fff;
    border-radius: 16px;
    width: 100%;
    max-width: 580px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    animation: modalSlideUp 0.2s ease-out;
}
@keyframes modalSlideUp {
    from { transform: translateY(15px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.ts-modal-header {
    padding: 20px 24px;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ts-modal-title {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #111827;
}
.ts-modal-sub {
    font-size: 13px;
    color: #4b5563;
    margin-top: 2px;
    display: block;
}
.ts-modal-close {
    background: transparent;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #6b7280;
    line-height: 1;
}

.ts-modal-body {
    padding: 22px 24px;
}
.ts-modal-section-label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #374151;
    margin-bottom: 6px;
}
.ts-modal-file-card {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
}
.ts-modal-file-icon {
    font-size: 24px;
}
.ts-modal-file-info {
    flex: 1;
    min-width: 0;
}
.ts-modal-file-info strong {
    display: block;
    font-size: 13.5px;
    color: #111827;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.ts-modal-file-info small {
    display: block;
    font-size: 12px;
    color: #64748b;
    margin-top: 2px;
}
.ts-modal-download-btn {
    background: #2563eb;
    color: #fff;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    flex-shrink: 0;
    transition: background 0.15s ease;
}
.ts-modal-download-btn:hover {
    background: #1d4ed8;
}

.ts-modal-notes-box {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-left: 3px solid #f2bd1d;
    padding: 8px 12px;
    border-radius: 4px;
    font-size: 12.5px;
    color: #334155;
    font-style: italic;
    margin-top: 4px;
}

.ts-modal-score-row {
    display: flex;
    align-items: center;
    gap: 10px;
}
.ts-modal-score-input {
    width: 90px;
    padding: 8px 12px;
    font-size: 18px;
    font-weight: 800;
    text-align: center;
    border: 1.5px solid #d1d5db;
    border-radius: 8px;
    outline: none;
}
.ts-modal-score-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}
.ts-modal-score-denom {
    font-size: 14px;
    font-weight: 700;
    color: #4b5563;
}
.ts-modal-textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 10px 12px;
    border: 1.5px solid #d1d5db;
    border-radius: 8px;
    font-size: 13px;
    font-family: inherit;
    resize: vertical;
    outline: none;
}
.ts-modal-textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.ts-modal-footer {
    padding: 16px 24px;
    background: #f9fafb;
    border-top: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
}
.ts-modal-btn-cancel {
    background: #fff;
    border: 1px solid #d1d5db;
    color: #4b5563;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}
.ts-modal-btn-cancel:hover {
    background: #f3f4f6;
}
.ts-modal-btn-save {
    background: #111827;
    border: none;
    color: #fff;
    padding: 8px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}
.ts-modal-btn-save:hover {
    background: #374151;
}

@media (max-width: 768px) {
    .ts-stats-bar { grid-template-columns: repeat(2, 1fr); }
    .ts-search-box { width: 100%; }
}
</style>

@endsection

@push('scripts')
<script>
function openGradingModal(data) {
    document.getElementById('modalStudentId').value = data.student_id;
    document.getElementById('modalStudentName').textContent = `${data.student_name} (@${data.username})`;
    document.getElementById('modalFileName').textContent = data.file_name;
    document.getElementById('modalFileMeta').textContent = `${data.file_size} • Dikumpulkan ${data.submitted_at}`;
    
    const downloadBtn = document.getElementById('modalFileDownloadBtn');
    downloadBtn.href = data.file_url;
    downloadBtn.setAttribute('download', data.file_name);

    const notesWrap = document.getElementById('modalNotesWrap');
    const notesBox = document.getElementById('modalStudentNotes');
    if (data.student_notes && data.student_notes.trim() !== '') {
        notesBox.textContent = `"${data.student_notes}"`;
        notesWrap.style.display = 'block';
    } else {
        notesWrap.style.display = 'none';
    }

    document.getElementById('modalMaxPointsLabel').textContent = data.max_points;
    document.getElementById('modalMaxPointsDenom').textContent = data.max_points;
    document.getElementById('modalScoreInput').max = data.max_points;
    document.getElementById('modalScoreInput').value = data.score;
    document.getElementById('modalFeedbackInput').value = data.teacher_feedback;

    const saveBtn = document.getElementById('modalSaveBtn');
    saveBtn.textContent = data.is_graded ? 'Update Nilai' : 'Simpan Nilai';

    document.getElementById('gradingModal').classList.add('active');
    setTimeout(() => {
        document.getElementById('modalScoreInput').focus();
    }, 100);
}

function closeGradingModal() {
    document.getElementById('gradingModal').classList.remove('active');
}

function closeModalOnBackdrop(e) {
    if (e.target.id === 'gradingModal') {
        closeGradingModal();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Escape key closes modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeGradingModal();
        }
    });

    // Search filter
    const searchInput = document.getElementById('tsSearchInput');
    const tableRows = document.querySelectorAll('.ts-table-row');
    const filterBtns = document.querySelectorAll('.ts-filter-btn');

    let currentFilter = 'all';

    function applyFilters() {
        const query = searchInput.value.toLowerCase().trim();

        tableRows.forEach(row => {
            const rowFilter = row.dataset.filter;
            const isSubmitted = row.dataset.isSubmitted === 'true';
            const userCellText = row.querySelector('.ts-user-cell')?.textContent.toLowerCase() || '';

            const matchesQuery = query === '' || userCellText.includes(query);

            let matchesCategory = false;
            if (currentFilter === 'all') {
                matchesCategory = true;
            } else if (currentFilter === 'submitted') {
                matchesCategory = isSubmitted;
            } else if (currentFilter === 'unsubmitted') {
                matchesCategory = !isSubmitted;
            } else if (currentFilter === 'need-grading') {
                matchesCategory = (rowFilter === 'need-grading');
            }

            if (matchesQuery && matchesCategory) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.dataset.filter;
            applyFilters();
        });
    });
});
</script>
@endpush
