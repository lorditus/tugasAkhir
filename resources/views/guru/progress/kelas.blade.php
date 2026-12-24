@extends('layouts.app')

@section('title', 'Progress - ' . $class['name'])
@section('page-title', 'Progress')

@section('content')

    <section class="page-header">
        <div>
            <a href="{{ route('guru.progress.index') }}" class="progress-back-link">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Progress
            </a>

            <span class="section-label">PROGRESS SISWA</span>

            <h2>{{ $class['name'] }}</h2>

            <p>{{ $class['description'] }}</p>
        </div>
    </section>

    <section class="progress-student-section" style="padding-top:42px;margin-top:0;">

        {{-- Ringkasan kelas --}}
        <div class="progress-class-summary">

            <div class="progress-class-summary-info">
                <span class="progress-summary-label">KELAS</span>

                <h3>{{ $class['name'] }}</h3>

                <span>
                    Kode kelas: <strong style="color: #111; letter-spacing: 1px;">{{ $class['code'] ?? $class->class_code }}</strong>
                </span>
            </div>

            @php
                $totalSiswa = count($students);
                $totalSelesai = collect($students)->where('status', 'completed')->count();
                $totalBelum = max(0, $totalSiswa - $totalSelesai);
            @endphp
            <div class="progress-class-summary-stats">

                <div class="progress-summary-stat">
                    <strong>{{ $totalSiswa }}</strong>
                    <span>Peserta didik</span>
                </div>

                <div class="progress-summary-stat">
                    <strong>{{ $totalSelesai }}</strong>
                    <span>Report selesai</span>
                </div>

                <div class="progress-summary-stat">
                    <strong>{{ $totalBelum }}</strong>
                    <span>Belum dibuat</span>
                </div>

            </div>

        </div>

        @if ($totalSiswa > 0)

            {{-- Header daftar murid --}}
            <div class="progress-student-header">
                <div>
                    <h3>Peserta Didik</h3>
                    <p>
                        Buka laporan setiap peserta didik untuk meninjau dan mengisi perkembangannya secara individual.
                    </p>
                </div>
            </div>

            {{-- Filter & Toolbar --}}
            <div class="progress-student-toolbar">
                <div class="progress-student-filters">
                    <button type="button" class="progress-filter-button active" data-filter="all">
                        Semua
                    </button>
                    <button type="button" class="progress-filter-button" data-filter="pending">
                        Belum Dibuat
                    </button>
                    <button type="button" class="progress-filter-button" data-filter="completed">
                        Sudah Dibuat
                    </button>
                </div>

            </div>

            {{-- Daftar murid --}}
            <div class="progress-student-list">
                @foreach ($students as $student)
                    <div class="progress-student-item" data-status="{{ $student['status'] }}">
                        <div class="student-avatar">
                            {{ $student['avatar'] ?? 'ST' }}
                        </div>

                        <div class="student-info">
                            <div class="student-identity">
                                <strong>{{ $student['name'] }}</strong>
                                <span>Student ID: {{ $student['student_id'] }}</span>
                            </div>

                            <div class="student-exercise-stats" style="display:flex;flex-wrap:wrap;gap:6px;margin-left:10px;">
                                @if (($student['not_done'] ?? 0) > 0)
                                    <span class="exercise-stat pending" style="display:inline-flex;align-items:center;gap:5px;padding:5px 8px;border-radius:7px;background:#f3f6fa;color:#53657b;font-size:11px;font-weight:600;line-height:1.25;"><i class="bi bi-hourglass-split"></i>{{ $student['not_done'] }} belum dikerjakan</span>
                                @endif
                                @if (($student['overdue_not_done'] ?? 0) > 0)
                                    <span class="exercise-stat overdue" style="display:inline-flex;align-items:center;gap:5px;padding:5px 8px;border-radius:7px;background:#fff2e9;color:#ad4b12;font-size:11px;font-weight:600;line-height:1.25;"><i class="bi bi-calendar-x"></i>{{ $student['overdue_not_done'] }} lewat tenggat</span>
                                @endif
                                @if (($student['late_exercises'] ?? 0) > 0)
                                    <span class="exercise-stat overdue" style="display:inline-flex;align-items:center;gap:5px;padding:5px 8px;border-radius:7px;background:#fff2e9;color:#ad4b12;font-size:11px;font-weight:600;line-height:1.25;"><i class="bi bi-clock-history"></i>{{ $student['late_exercises'] }} dikerjakan terlambat</span>
                                @endif
                                @if (($student['not_done'] ?? 0) === 0 && ($student['late_exercises'] ?? 0) === 0)
                                    <span class="exercise-stat clear" style="display:inline-flex;align-items:center;gap:5px;padding:5px 8px;border-radius:7px;background:#edf8f0;color:#39804e;font-size:11px;font-weight:600;line-height:1.25;"><i class="bi bi-check-circle"></i>Tidak ada latihan lewat tenggat</span>
                                @endif
                            </div>
                        </div>

                        <div class="student-card-actions">
                            <div class="student-report-status {{ $student['status'] }}">
                                <span></span>
                                {{ $student['status'] === 'completed' ? 'Rapor sudah dibuat' : 'Rapor belum dibuat' }}
                            </div>

                            <a href="{{ route('guru.progress.report', [
                                'classId' => $class['id'],
                                'studentId' => $student['id'],
                            ]) }}" class="student-report-link" title="Buka laporan murid" style="display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:32px;padding:0 9px;border:1px solid #e4e0d9;border-radius:8px;background:#fff;color:#263142;font-size:11px;font-weight:600;text-decoration:none;">
                                <i class="bi bi-book-half"></i>
                                <span>Lihat saja</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        @else

            {{-- KONDISI JIKA BELUM ADA SISWA --}}
            <div class="progress-empty-container">
                <div class="progress-empty-illustration">
                    <i class="bi bi-mortarboard-fill icon-theme-gold"></i>
                </div>

                <h3>Belum Ada Peserta Didik di Kelas Ini</h3>

                <p>
                    Kelas <strong>{{ $class['name'] }}</strong> saat ini belum memiliki murid yang terdaftar. Bagikan kode kelas berikut kepada siswa Anda agar mereka dapat bergabung dan mulai mengikuti pembelajaran.
                </p>

                {{-- Kotak Salin Kode Kelas --}}
                <div class="progress-empty-code-card">
                    <span class="progress-empty-code-label">Kode Bergabung Kelas</span>
                    <div class="progress-empty-code-row">
                        <span class="progress-empty-code-badge" id="classCodeDisplay">{{ $class['code'] ?? $class->class_code }}</span>
                        <button type="button" class="progress-empty-copy-btn" id="copyCodeBtn" onclick="copyClassCode('{{ $class['code'] ?? $class->class_code }}')">
                            <span id="copyIcon"><i class="bi bi-clipboard"></i></span>
                            <span id="copyText">Salin Kode</span>
                        </button>
                    </div>
                </div>

                {{-- Panduan Singkat untuk Guru --}}
                <div class="progress-empty-steps">
                    <div class="progress-empty-step-item">
                        <div class="progress-step-num">1</div>
                        <div class="progress-step-text">
                            <strong>Bagikan Kode Kelas</strong>
                            <span>Kirimkan kode kelas di atas kepada murid melalui grup atau pengumuman.</span>
                        </div>
                    </div>

                    <div class="progress-empty-step-item">
                        <div class="progress-step-num">2</div>
                        <div class="progress-step-text">
                            <strong>Murid Bergabung</strong>
                            <span>Murid masuk ke menu <em>Kelas Saya > Gabung Kelas</em> lalu memasukkan kode ini.</span>
                        </div>
                    </div>

                    <div class="progress-empty-step-item">
                        <div class="progress-step-num">3</div>
                        <div class="progress-step-text">
                            <strong>Pantau Perkembangan</strong>
                            <span>Setelah murid bergabung, capaian kuis, tugas, dan progress report akan otomatis muncul di sini.</span>
                        </div>
                    </div>
                </div>

                {{-- Navigasi / Aksi --}}
                <div class="progress-empty-actions">
                    <a href="{{ route('guru.kelas.detail', $class['id']) }}" class="progress-primary-action-btn">
                        Kelola Kelas & Materi <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('guru.progress.index') }}" class="progress-secondary-btn">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kelas
                    </a>
                </div>
            </div>

        @endif

    </section>

@endsection

@push('scripts')
    <script>
        // Fungsi Salin Kode Kelas
        function copyClassCode(code) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(code).then(showCopiedState).catch(() => fallbackCopy(code));
            } else {
                fallbackCopy(code);
            }
        }

        function fallbackCopy(code) {
            const textArea = document.createElement("textarea");
            textArea.value = code;
            textArea.style.position = "fixed";
            textArea.style.left = "-999999px";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                showCopiedState();
            } catch (err) {
                console.error('Gagal menyalin:', err);
            }
            document.body.removeChild(textArea);
        }

        function showCopiedState() {
            const btn = document.getElementById('copyCodeBtn');
            const text = document.getElementById('copyText');
            const icon = document.getElementById('copyIcon');
            if (!btn || !text) return;

            btn.classList.add('copied');
            text.textContent = 'Tersalin!';
            if (icon) icon.textContent = '✓';

            setTimeout(() => {
                btn.classList.remove('copied');
                text.textContent = 'Salin Kode';
                if (icon) icon.textContent = '📋';
            }, 2000);
        }

        // Script untuk tabel murid (jika ada murid)
        const filterButtons = document.querySelectorAll('.progress-filter-button');
        const studentItems = document.querySelectorAll('.progress-student-item');
        if (filterButtons.length > 0) {
            filterButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    filterButtons.forEach(function(item) {
                        item.classList.remove('active');
                    });
                    this.classList.add('active');

                    const filter = this.dataset.filter;
                    studentItems.forEach(function(student) {
                        const status = student.dataset.status;
                        if (filter === 'all' || filter === status) {
                            student.style.display = 'flex';
                        } else {
                            student.style.display = 'none';
                        }
                    });
                });
            });
        }

    </script>
@endpush
