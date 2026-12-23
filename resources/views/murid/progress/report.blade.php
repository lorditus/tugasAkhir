@extends('layouts.appMurid')

@section('title', 'Progress Report — ' . $class->name)
@section('page-title', 'Progress Report')

@section('content')
    <div class="report-screen-only">
        <section class="page-header report-page-header">
            <div>
                <a href="{{ route('murid.progress.index') }}" class="progress-back-link">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Progres Belajar
                </a>

                <span class="section-label">PROGRESS REPORT</span>
                <h2>{{ $report?->title ?? ('Laporan Perkembangan — ' . $class->name) }}</h2>
                <p>
                    Rangkuman capaian pembelajaran, penguasaan materi, dan catatan evaluasi guru di kelas <strong>{{ $class->name }}</strong>.
                </p>
            </div>

            <div class="report-header-actions" style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
                <button type="button" class="secondary-button" onclick="window.print()" style="margin: 0; height: 42px; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                    <span>Cetak / Unduh PDF Rapor</span>
                </button>
            </div>
        </section>

        {{-- IDENTITAS REPORT + PROGRESS BAR DIGABUNG DI PANEL ATAS --}}
        <section class="report-identity-card" style="flex-direction: column; align-items: stretch; gap: 20px;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px;">
                <div class="report-student-profile">
                    <div class="report-student-avatar">
                        {{ $student['avatar'] ?? 'ST' }}
                    </div>

                    <div>
                        <span class="report-profile-label">PESERTA DIDIK</span>
                        <h3>{{ $student['name'] }}</h3>
                        <p>Student ID: {{ $student['student_id'] }}</p>
                    </div>
                </div>

                <div class="report-identity-details">
                    <div>
                        <span>Kelas</span>
                        <strong>{{ $class->name }}</strong>
                    </div>

                    <div>
                        <span>Level Kemampuan</span>
                        <strong>CEFR {{ $student['level'] }}</strong>
                    </div>

                    <div>
                        <span>Periode Laporan</span>
                        <strong>
                            @if ($report && $report->period_start && $report->period_end)
                                {{ $report->period_start->format('d M Y') }} — {{ $report->period_end->format('d M Y') }}
                            @else
                                Semester Berjalan
                            @endif
                        </strong>
                    </div>

                    <div>
                        <span>Status Rapor</span>
                        <strong style="color: {{ $report ? '#15803d' : '#591202' }};">
                            <i class="bi {{ $report ? 'bi-check-circle-fill' : 'bi-circle-fill' }} me-1"></i>
                            {{ $report ? 'Resmi Diterbitkan Guru' : 'Otomatis Terhitung Sistem' }}
                        </strong>
                    </div>
                </div>

                <div class="report-teacher-profile">
                    <span class="report-profile-label">GURU PENGAJAR</span>
                    <strong>{{ $teacherName }}</strong>
                    <span>Teacher · Germ.id</span>
                </div>
            </div>

            {{-- PROGRESS BAR MATERI DIGABUNG DI PANEL ATAS --}}
            <div class="report-material-progress" style="border-top: 1px solid var(--border, #E8E3DC); padding-top: 16px; margin-top: 0;">
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                    <div>
                        <span class="section-label" style="margin-bottom: 2px;">PROGRESS MATERI PELAJARAN</span>
                        <span class="small text-muted">{{ $completedMaterials }} dari {{ $totalMaterials }} materi selesai dipelajari</span>
                    </div>
                    <strong style="font-size: 18px; color: #0D090B;">{{ $materialPercent }}% Tuntas</strong>
                </div>
                <div class="report-progress-track">
                    <span style="width: {{ $materialPercent }}%;"></span>
                </div>
            </div>
        </section>

        @php
            $latihanItems = collect($allItems)->filter(fn($i) => ($i['type'] ?? '') !== 'assignment')->values();
            $tugasItems = collect($allItems)->filter(fn($i) => ($i['type'] ?? '') === 'assignment')->values();
        @endphp

        {{-- TABEL 1: LATIHAN --}}
        <section class="report-section">
            <div class="report-section-heading">
                <div>
                    <span class="section-label">DETAIL PENILAIAN</span>
                    <h3>Daftar Nilai Latihan</h3>
                    <p>Rekap seluruh latihan dan kuis yang telah dikerjakan pada kelas ini.</p>
                </div>
            </div>

            <div class="report-table-wrapper table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Materi / Modul</th>
                            <th style="text-align: center;">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latihanItems as $item)
                            <tr>
                                <td style="font-size: 13px; color: #64748b; white-space: nowrap;">
                                    {{ $item['submitted_at'] ?? '-' }}
                                </td>
                                <td>
                                    <span class="report-type {{ $item['type'] }}">
                                        {{ $item['type_label'] }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ $item['title'] }}</strong>
                                    @if (!empty($item['material']) && $item['material'] !== '-')
                                        <small class="d-block text-muted">{{ $item['material'] }}</small>
                                    @endif
                                </td>
                                <td class="report-table-score" style="text-align: center;">
                                    @if ($item['score'] !== null)
                                        <strong style="color: {{ $item['score'] >= 70 ? '#15803d' : '#D99B00' }};">{{ $item['score'] }}</strong>
                                    @else
                                        <span style="color: #94a3b8;">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: #64748b; padding: 28px;">
                                    Belum ada aktivitas latihan yang tercatat untuk kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- TABEL 2: TUGAS --}}
        <section class="report-section">
            <div class="report-section-heading">
                <div>
                    <span class="section-label">DETAIL PENILAIAN</span>
                    <h3>Daftar Nilai Tugas</h3>
                    <p>Rekap seluruh tugas berkas yang telah dikumpulkan pada kelas ini.</p>
                </div>
            </div>

            <div class="report-table-wrapper table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Materi / Modul</th>
                            <th style="text-align: center;">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tugasItems as $item)
                            <tr>
                                <td style="font-size: 13px; color: #64748b; white-space: nowrap;">
                                    {{ $item['submitted_at'] ?? '-' }}
                                </td>
                                <td>
                                    <span class="report-type {{ $item['type'] }}">
                                        {{ $item['type_label'] }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ $item['title'] }}</strong>
                                    @if (!empty($item['material']) && $item['material'] !== '-')
                                        <small class="d-block text-muted">{{ $item['material'] }}</small>
                                    @endif
                                </td>
                                <td class="report-table-score" style="text-align: center;">
                                    @if ($item['score'] !== null)
                                        <strong style="color: {{ $item['score'] >= 70 ? '#15803d' : '#D99B00' }};">{{ $item['score'] }}</strong>
                                    @else
                                        <span style="color: #94a3b8;">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: #64748b; padding: 28px;">
                                    Belum ada tugas yang tercatat untuk kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- CATATAN & EVALUASI GURU (READ-ONLY) --}}
        <section class="report-section">
            <div class="report-section-heading">
                <div>
                    <span class="section-label">EVALUASI GURU</span>
                    <h3>Catatan Perkembangan Pembelajaran</h3>
                    <p>Ulasan langsung dari guru pengajar mengenai performa dan perkembangan belajar siswa.</p>
                </div>
            </div>

            @if ($report && !empty($report->note))
                <div style="background: linear-gradient(135deg, #fffdf5 0%, #ffffff 100%); border: 1px solid #f2e29f; border-left: 6px solid #eab308; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; border-bottom: 1px solid #fef3c7; padding-bottom: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="bi bi-person-workspace fs-4 icon-theme-brown"></i>
                            <div>
                                <strong style="color: #1e293b; font-size: 15px; display: block;">{{ $teacherName }}</strong>
                                <small style="color: #64748b;">Pengajar Kelas {{ $class->name }}</small>
                            </div>
                        </div>
                        <span style="background: #fef9c3; color: #854d0e; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 9999px;">
                            {{ $report->updated_at ? $report->updated_at->format('d M Y') : 'Terbaru' }}
                        </span>
                    </div>

                    <p style="font-size: 15px; line-height: 1.8; color: #334155; margin: 0; white-space: pre-line; font-style: italic;">
                        "{{ $report->note }}"
                    </p>
                </div>
            @else
                <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 14px; padding: 24px; text-align: center;">
                    <i class="bi bi-pencil-square fs-3 d-block mb-2 icon-theme-muted"></i>
                    <h4 style="font-size: 15px; color: #334155; margin: 0 0 4px;">Catatan Guru Sedang Dipersiapkan</h4>
                    <p style="font-size: 13px; color: #64748b; margin: 0; max-width: 500px; margin-inline: auto;">
                        Guru belum menerbitkan ulasan tertulis untuk periode ini. Seluruh progres dan nilai pengerjaan kamu tetap tercatat secara otomatis di atas.
                    </p>
                </div>
            @endif
        </section>

        {{-- PROFIL --}}
        <section class="report-profile-grid">
            <div class="report-profile-card">
                <span class="section-label">PESERTA DIDIK</span>
                <h3>Profil Siswa</h3>
                <div class="report-profile-row">
                    <span>Nama Lengkap</span>
                    <strong>{{ $student['name'] }}</strong>
                </div>
                <div class="report-profile-row">
                    <span>Student ID</span>
                    <strong>{{ $student['student_id'] }}</strong>
                </div>
                <div class="report-profile-row">
                    <span>Tingkat CEFR</span>
                    <strong>CEFR {{ $student['level'] }}</strong>
                </div>
            </div>

            <div class="report-profile-card">
                <span class="section-label">GURU PENGAJAR</span>
                <h3>Profil Pengajar</h3>
                <div class="report-profile-row">
                    <span>Nama Guru</span>
                    <strong>{{ $teacherName }}</strong>
                </div>
                <div class="report-profile-row">
                    <span>Kelas</span>
                    <strong>{{ $class->name }}</strong>
                </div>
                <div class="report-profile-row">
                    <span>Kode Kelas</span>
                    <strong>{{ $class->class_code }}</strong>
                </div>
                <div class="report-profile-row">
                    <span>Platform</span>
                    <strong>Germ.id Learning Management System</strong>
                </div>
            </div>
        </section>

        {{-- RATA-RATA NILAI AKHIR DI BAWAH SENDIRI --}}
        <section class="report-section">
            <div class="report-section-heading">
                <div>
                    <span class="section-label">REKAPITULASI AKHIR</span>
                    <h3>Rata-rata Nilai Akhir</h3>
                    <p>Seluruh nilai di bawah terhitung secara otomatis dari aktivitas yang telah kamu kerjakan.</p>
                </div>
            </div>

            <div class="report-score-grid" style="grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));">
                <div class="report-score-card">
                    <span>LATIHAN</span>
                    <strong>{{ $latihanAvg ?: '-' }}</strong>
                    <small>{{ $latihanCount }} aktivitas latihan</small>
                </div>

                <div class="report-score-card">
                    <span>KUIS</span>
                    <strong>{{ $kuisAvg ?: '-' }}</strong>
                    <small>{{ $kuisCount }} kuis</small>
                </div>

                <div class="report-score-card">
                    <span>TUGAS BERKAS</span>
                    <strong>{{ $tugasAvg ?: '-' }}</strong>
                    <small>{{ $tugasCount }} tugas upload</small>
                </div>

                <div class="report-score-card highlight">
                    <span>RATA-RATA NILAI AKHIR</span>
                    <strong>{{ $finalScore ?: '-' }}</strong>
                    <small>
                        @if ($finalScore >= 85)
                            Sangat Baik (Sehr Gut)
                        @elseif ($finalScore >= 70)
                            Baik (Gut)
                        @elseif ($finalScore > 0)
                            Cukup (Befriedigend)
                        @else
                            Belum Ada Nilai
                        @endif
                    </small>
                </div>
            </div>
        </section>
    </div>

    {{-- DOKUMEN RAPOR RESMI UNTUK PRINT / PDF PREVIEW --}}
    @include('partials.raporPrintSheet', ['teacherName' => $teacherName])
@endsection
