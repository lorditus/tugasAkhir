@extends(!empty($isAdmin) ? 'layouts.appAdmin' : 'layouts.app')

@section('title', 'Progress Report — ' . $student['name'])
@section('page-title', 'Progress Report')

@section('content')
    <div class="report-screen-only">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span class="fw-semibold">{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <section class="page-header report-page-header">
            <div>
                <a href="{{ $isAdmin ? route('admin.kelas.show', $class->id) : route('guru.progress.class', $class->id) }}" class="progress-back-link">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke {{ $class->name }}
                </a>

                <span class="section-label">PROGRESS REPORT</span>
                <h2>{{ $student['title'] ?? ('Laporan Perkembangan — ' . $class->name) }}</h2>
                <p>
                    Laporan perkembangan pembelajaran siswa <strong>{{ $student['name'] }}</strong> selama mengikuti kelas <strong>{{ $class->name }}</strong>.
                </p>
            </div>

            <div class="report-header-actions" style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
                <button type="button" class="secondary-button" onclick="printRaporPdf()" style="margin: 0; height: 42px; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap;">Cetak / Unduh PDF Rapor</button>
                @unless ($isAdmin)
                    <button type="button" class="primary-button" onclick="document.getElementById('noteForm').submit()" style="margin: 0; height: 42px; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap;">Simpan Report</button>
                @endunless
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
                        <strong>{{ $student['period_display'] }}</strong>
                    </div>

                    <div>
                        <span>Status Rapor</span>
                        <strong style="color: {{ $report ? '#15803d' : '#D99B00' }};">
                            <i class="bi {{ $report ? 'bi-check-circle-fill' : 'bi-circle-fill' }} me-1"></i>
                            {{ $report ? 'Sudah Diterbitkan' : 'Draft' }}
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
                    <p>Rekap seluruh latihan dan kuis yang telah dikerjakan siswa pada kelas ini.</p>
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
                                    @if (!empty($item['status']))
                                        <span class="report-status {{ $item['status_class'] ?? 'pending' }}">{{ $item['status'] }}</span>
                                    @endif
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
                                    Belum ada aktivitas latihan untuk kelas ini.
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
                    <p>Rekap seluruh tugas berkas yang telah dikumpulkan siswa pada kelas ini.</p>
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
                                    @if (!empty($item['status']))
                                        <span class="report-status {{ $item['status_class'] ?? 'pending' }}">{{ $item['status'] }}</span>
                                    @endif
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
                                    Belum ada tugas untuk kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- CATATAN GURU --}}
        @if ($isAdmin)
            <section class="report-section">
                <div class="report-section-heading">
                    <div>
                        <span class="section-label">EVALUASI GURU</span>
                        <h3>Catatan Perkembangan Pembelajaran</h3>
                    </div>
                </div>
                <div class="report-note-box">
                    {{ $report?->note ?: 'Belum ada catatan evaluasi dari guru untuk siswa ini.' }}
                </div>
            </section>
        @else
        <section class="report-section">
            <div class="report-section-heading">
                <div>
                    <span class="section-label">EVALUASI GURU</span>
                    <h3>Catatan Perkembangan Pembelajaran</h3>
                    <p>Catatan ini akan tersimpan di database dan tampil pada rapor siswa.</p>
                </div>
            </div>

            <form id="noteForm" action="{{ route('guru.progress.report.simpan', ['classId' => $class->id, 'studentId' => $student['id']]) }}" method="POST">
                @csrf
                <div class="report-note-box" style="display: flex; flex-direction: column; gap: 16px;">
                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 14px;">
                        <div>
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Judul Laporan</label>
                            <input type="text" id="inputReportTitle" name="title" value="{{ old('title', $student['title']) }}" required
                                style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: inherit;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Periode Mulai</label>
                            <input type="date" id="inputPeriodStart" name="period_start" value="{{ old('period_start', $student['period_start']) }}" required
                                style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: inherit;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Periode Selesai</label>
                            <input type="date" id="inputPeriodEnd" name="period_end" value="{{ old('period_end', $student['period_end']) }}" required
                                style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: inherit;">
                        </div>
                    </div>

                    <div>
                        <label for="inputCefrLevel" style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Level CEFR Peserta Didik</label>
                        <select id="inputCefrLevel" name="cefr_level_id"
                            style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: inherit; background: #fff;">
                            @foreach ($cefrLevels as $lvl)
                                <option value="{{ $lvl->id }}" {{ (int) old('cefr_level_id', $student['cefr_level_id']) === (int) $lvl->id ? 'selected' : '' }}>
                                    CEFR {{ $lvl->code }} — {{ $lvl->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Catatan &amp; Rekomendasi Evaluasi</label>
                        <textarea id="inputReportNote" name="note" rows="5" placeholder="Tuliskan catatan perkembangan siswa..." required style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: inherit; line-height: 1.6;">{{ old('note', $student['note']) }}</textarea>
                    </div>

                    <div class="report-note-footer">
                        <span>
                            Catatan ini akan tersimpan ke database dan dapat dibaca oleh siswa di progress report mereka.
                            @if ($student['updated_at'])
                                <br><small style="color: #64748b;">Terakhir diperbarui: {{ $student['updated_at'] }}</small>
                            @endif
                        </span>

                        <button type="submit" class="primary-button">
                            Simpan Catatan ke DB
                        </button>
                    </div>
                </div>
            </form>
        </section>
        @endif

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
                    <p>Akumulasi rata-rata nilai dari seluruh latihan dan tugas yang telah dinilai.</p>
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

@push('scripts')
<script>
    function syncPrintRaporFields() {
        const titleEl = document.getElementById('inputReportTitle');
        const noteEl = document.getElementById('inputReportNote');
        const startEl = document.getElementById('inputPeriodStart');
        const endEl = document.getElementById('inputPeriodEnd');

        const printSub = document.getElementById('printRaporSubtitle');
        const printNote = document.getElementById('printRaporNote');
        const printPeriod = document.getElementById('printRaporPeriod');

        if (titleEl && printSub && titleEl.value.trim()) {
            printSub.textContent = titleEl.value.trim();
        }
        if (noteEl && printNote) {
            printNote.textContent = noteEl.value.trim() || 'Belum ada catatan evaluasi tertulis dari guru pengajar untuk periode ini.';
        }
        if (startEl && endEl && printPeriod && startEl.value && endEl.value) {
            const fmt = (val) => {
                const d = new Date(val + 'T00:00:00');
                return isNaN(d.getTime()) ? val : d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            };
            printPeriod.textContent = fmt(startEl.value) + ' — ' + fmt(endEl.value);
        }
    }

    function printRaporPdf() {
        syncPrintRaporFields();
        window.print();
    }

    window.addEventListener('beforeprint', syncPrintRaporFields);
</script>
@endpush
