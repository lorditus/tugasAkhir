{{-- TEMPLATE DOKUMEN RAPOR RESMI (KHUSUS CETAK / PDF PREVIEW) --}}
@php
    $predikatText = $finalScore >= 85
        ? 'Sangat Baik (Sehr Gut)'
        : ($finalScore >= 70
            ? 'Baik (Gut)'
            : ($finalScore > 0 ? 'Cukup (Befriedigend)' : 'Belum Ada Nilai'));

    $raporTitle = $report?->title ?? ($student['title'] ?? ('Laporan Perkembangan — ' . $class->name));
    $raporPeriod = ($report && $report->period_start && $report->period_end)
        ? ($report->period_start->format('d M Y') . ' — ' . $report->period_end->format('d M Y'))
        : ($student['period_display'] ?? 'Semester Berjalan');
    $raporNote = $report?->note ?? ($student['note'] ?? '');
@endphp

<div id="raporPrintSheet" class="rapor-print-sheet" aria-hidden="true">
    {{-- KOP RAPOR --}}
    <header class="rapor-kop">
        <div class="rapor-kop-brand">
            <div>
                <div class="rapor-kop-org">GERM.ID — LEARNING MANAGEMENT SYSTEM</div>
                <h1 class="rapor-kop-title">LAPORAN PROGRESS</h1>
                <p id="printRaporSubtitle" class="rapor-kop-sub">{{ $raporTitle }}</p>
            </div>
        </div>
        <div class="rapor-kop-meta">
            <div><span>Kode Kelas</span><strong>{{ $class->class_code ?? '-' }}</strong></div>
            <div><span>Tanggal Cetak</span><strong>{{ now()->format('d M Y') }}</strong></div>
        </div>
    </header>

    <div class="rapor-kop-line"></div>

    {{-- IDENTITAS PESERTA DIDIK & KELAS --}}
    <section class="rapor-block">
        <table class="rapor-identity-table">
            <tbody>
                <tr>
                    <td class="lbl">Nama Peserta Didik</td>
                    <td class="sep">:</td>
                    <td class="val"><strong>{{ $student['name'] }}</strong></td>

                    <td class="lbl">Kelas</td>
                    <td class="sep">:</td>
                    <td class="val"><strong>{{ $class->name }}</strong></td>
                </tr>
                <tr>
                    <td class="lbl">ID Peserta Didik</td>
                    <td class="sep">:</td>
                    <td class="val">{{ $student['student_id'] }}</td>

                    <td class="lbl">Tingkat CEFR</td>
                    <td class="sep">:</td>
                    <td class="val"><strong>CEFR {{ $student['level'] }}</strong></td>
                </tr>
                <tr>
                    <td class="lbl">Periode Laporan</td>
                    <td class="sep">:</td>
                    <td class="val" id="printRaporPeriod">{{ $raporPeriod }}</td>

                    <td class="lbl">Guru Pengajar</td>
                    <td class="sep">:</td>
                    <td class="val">{{ $teacherName }}</td>
                </tr>
                <tr>
                    <td class="lbl">Status Rapor</td>
                    <td class="sep">:</td>
                    <td class="val" colspan="4">{{ $report ? 'Resmi Diterbitkan Guru' : 'Terhitung Otomatis Sistem' }}</td>
                </tr>
            </tbody>
        </table>

        {{-- KETUNTASAN MATERI DIGABUNG DI PANEL ATAS --}}
        <div class="rapor-material-box" style="margin-top: 8px;">
            <div class="rapor-material-row">
                <span>Progress Materi Pelajaran: <strong>{{ $completedMaterials }} dari {{ $totalMaterials }} modul selesai dipelajari</strong></span>
                <strong>{{ $materialPercent }}%</strong>
            </div>
            <div class="rapor-progress-track">
                <div class="rapor-progress-fill" style="width: {{ $materialPercent }}%;"></div>
            </div>
        </div>
    </section>

    @php
        $printLatihanItems = collect($allItems)->filter(fn($i) => ($i['type'] ?? '') !== 'assignment')->values();
        $printTugasItems = collect($allItems)->filter(fn($i) => ($i['type'] ?? '') === 'assignment')->values();
    @endphp

    {{-- A. RINCIAN PENILAIAN LATIHAN --}}
    <section class="rapor-block">
        <h2 class="rapor-section-title">A. Daftar Nilai Latihan</h2>
        <table class="rapor-detail-table">
            <thead>
                <tr>
                    <th style="width: 95px;">Tanggal</th>
                    <th style="width: 90px; text-align: center;">Jenis</th>
                    <th>Materi / Modul</th>
                    <th style="width: 64px; text-align: center;">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($printLatihanItems as $item)
                    <tr>
                        <td>{{ $item['submitted_at'] ?? '-' }}</td>
                        <td style="text-align: center;">{{ $item['type_label'] }}</td>
                        <td>
                            <strong>{{ $item['title'] }}</strong>
                            @if (!empty($item['material']) && $item['material'] !== '-')
                                <div style="font-size: 9.5px; color: #64748b;">{{ $item['material'] }}</div>
                            @endif
                        </td>
                        <td style="text-align: center;"><strong>{{ $item['score'] !== null ? $item['score'] : '-' }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748b; padding: 14px;">
                            Belum ada aktivitas latihan yang tercatat pada kelas ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- B. RINCIAN PENILAIAN TUGAS --}}
    <section class="rapor-block">
        <h2 class="rapor-section-title">B. Daftar Nilai Tugas</h2>
        <table class="rapor-detail-table">
            <thead>
                <tr>
                    <th style="width: 95px;">Tanggal</th>
                    <th style="width: 90px; text-align: center;">Jenis</th>
                    <th>Materi / Modul</th>
                    <th style="width: 64px; text-align: center;">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($printTugasItems as $item)
                    <tr>
                        <td>{{ $item['submitted_at'] ?? '-' }}</td>
                        <td style="text-align: center;">{{ $item['type_label'] }}</td>
                        <td>
                            <strong>{{ $item['title'] }}</strong>
                            @if (!empty($item['material']) && $item['material'] !== '-')
                                <div style="font-size: 9.5px; color: #64748b;">{{ $item['material'] }}</div>
                            @endif
                        </td>
                        <td style="text-align: center;"><strong>{{ $item['score'] !== null ? $item['score'] : '-' }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748b; padding: 14px;">
                            Belum ada tugas yang tercatat pada kelas ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- C. CATATAN & EVALUASI GURU --}}
    <section class="rapor-block">
        <h2 class="rapor-section-title">C. Catatan &amp; Evaluasi Guru</h2>
        <div class="rapor-note-card">
            <p id="printRaporNote">{{ !empty($raporNote) ? $raporNote : 'Belum ada catatan evaluasi tertulis dari guru pengajar untuk periode ini.' }}</p>
        </div>
    </section>

    {{-- D. RATA-RATA NILAI AKHIR (DI BAWAH SENDIRI) --}}
    <section class="rapor-block">
        <h2 class="rapor-section-title">D. Rata-rata Nilai Akhir</h2>
        <table class="rapor-summary-table">
            <thead>
                <tr>
                    <th>Rata-rata Latihan</th>
                    <th>Rata-rata Kuis</th>
                    <th>Rata-rata Tugas</th>
                    <th class="highlight-col">Rata-rata Nilai Akhir</th>
                    <th class="highlight-col">Predikat</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $latihanAvg ?: '-' }}</strong>
                        <small>{{ $latihanCount }} aktivitas</small>
                    </td>
                    <td>
                        <strong>{{ $kuisAvg ?: '-' }}</strong>
                        <small>{{ $kuisCount }} kuis</small>
                    </td>
                    <td>
                        <strong>{{ $tugasAvg ?: '-' }}</strong>
                        <small>{{ $tugasCount }} tugas</small>
                    </td>
                    <td class="highlight-col">
                        <strong class="final-score">{{ $finalScore ?: '-' }}</strong>
                        <small>Skala 0 – 100</small>
                    </td>
                    <td class="highlight-col">
                        <strong>{{ $predikatText }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    {{-- E. PENGESAHAN / TANDA TANGAN --}}
    <footer class="rapor-signatures">
        <div class="rapor-sig-col">
            <p class="rapor-sig-role">Mengetahui,<br>Peserta Didik</p>
            <div class="rapor-sig-space"></div>
            <div class="rapor-sig-name">{{ $student['name'] }}</div>
            <div class="rapor-sig-id">ID: {{ $student['student_id'] }}</div>
        </div>

        <div class="rapor-sig-col">
            <p class="rapor-sig-role">Dicetak pada {{ now()->format('d M Y') }}<br>Guru Pengajar</p>
            <div class="rapor-sig-space"></div>
            <div class="rapor-sig-name">{{ $teacherName }}</div>
            <div class="rapor-sig-id">Pengajar {{ $class->name }}</div>
        </div>
    </footer>
</div>

<style>
    .rapor-print-sheet {
        display: none;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm 14mm;
        }

        html, body {
            background: #ffffff !important;
            color: #111827 !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: 'Segoe UI', Arial, sans-serif !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Sembunyikan seluruh layout UI web guru & murid */
        .sidebar,
        .topbar,
        .murid-sidebar,
        .murid-header,
        .report-screen-only,
        .report-header-actions,
        .progress-back-link {
            display: none !important;
        }

        .app-layout,
        .murid-layout,
        .main-content,
        .murid-main-content,
        .content-wrapper,
        .murid-content {
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            background: #ffffff !important;
            box-shadow: none !important;
        }

        .rapor-print-sheet {
            display: block !important;
            width: 100%;
            color: #111827;
            font-size: 11px;
            line-height: 1.45;
        }

        .rapor-kop {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 10px;
        }

        .rapor-kop-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .rapor-kop-org {
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #A62103;
            margin-bottom: 3px;
        }

        .rapor-kop-title {
            font-size: 20px;
            font-weight: 800;
            margin: 0;
            color: #0D090B;
            letter-spacing: 0.4px;
        }

        .rapor-kop-sub {
            font-size: 11px;
            color: #555555;
            margin: 3px 0 0;
        }

        .rapor-kop-meta {
            text-align: right;
            font-size: 10px;
            color: #555555;
            flex-shrink: 0;
        }

        .rapor-kop-meta div {
            margin-bottom: 3px;
        }

        .rapor-kop-meta span {
            margin-right: 6px;
        }

        .rapor-kop-meta strong {
            color: #0D090B;
        }

        .rapor-kop-line {
            height: 3.5px;
            background: linear-gradient(90deg, #0D090B 0%, #0D090B 34%, #A62103 34%, #A62103 67%, #F2BD1D 67%, #F2BD1D 100%);
            border-radius: 2px;
            margin-bottom: 14px;
        }

        .rapor-block {
            margin-bottom: 14px;
            page-break-inside: avoid;
        }

        .rapor-section-title {
            font-size: 11.5px;
            font-weight: 800;
            color: #0D090B;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 6px;
            padding-bottom: 4px;
            border-bottom: 1.5px solid #E8E3DC;
        }

        .rapor-identity-table {
            width: 100%;
            border-collapse: collapse;
            background: #FAF7F2;
            border: 1px solid #E8E3DC;
            border-radius: 6px;
        }

        .rapor-identity-table td {
            padding: 5px 8px;
            font-size: 10.5px;
            vertical-align: top;
        }

        .rapor-identity-table td.lbl {
            width: 16%;
            color: #666666;
            white-space: nowrap;
        }

        .rapor-identity-table td.sep {
            width: 2%;
            color: #777777;
            text-align: center;
        }

        .rapor-identity-table td.val {
            width: 32%;
            color: #0D090B;
        }

        .rapor-summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rapor-summary-table th,
        .rapor-summary-table td {
            border: 1px solid #E8E3DC;
            padding: 7px 8px;
            text-align: center;
            vertical-align: middle;
        }

        .rapor-summary-table th {
            background: #FAF7F2;
            font-size: 9.5px;
            font-weight: 700;
            color: #0D090B;
            text-transform: uppercase;
        }

        .rapor-summary-table th.highlight-col {
            background: #FEF3C7;
            color: #A62103;
        }

        .rapor-summary-table td.highlight-col {
            background: #FFFDF5;
        }

        .rapor-summary-table td strong {
            display: block;
            font-size: 14px;
            color: #0D090B;
        }

        .rapor-summary-table td strong.final-score {
            font-size: 16px;
            color: #A62103;
        }

        .rapor-summary-table td small {
            display: block;
            font-size: 9px;
            color: #777777;
            margin-top: 2px;
        }

        .rapor-material-box {
            border: 1px solid #E8E3DC;
            background: #FAF7F2;
            padding: 8px 12px;
            border-radius: 6px;
        }

        .rapor-material-row {
            display: flex;
            justify-content: space-between;
            font-size: 10.5px;
            margin-bottom: 6px;
            color: #0D090B;
        }

        .rapor-progress-track {
            width: 100%;
            height: 8px;
            background: #E8E3DC;
            border-radius: 999px;
            overflow: hidden;
        }

        .rapor-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #A62103 0%, #F2BD1D 100%);
            border-radius: 999px;
        }

        .rapor-detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rapor-detail-table th,
        .rapor-detail-table td {
            border: 1px solid #E8E3DC;
            padding: 6px 8px;
            font-size: 10px;
            text-align: left;
            color: #0D090B;
        }

        .rapor-detail-table th {
            background: #0D090B;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 9.5px;
            text-transform: uppercase;
            border-bottom: 2px solid #A62103;
        }

        .rapor-detail-table tbody tr:nth-child(even) {
            background: #FAF7F2;
        }

        .rapor-detail-table tr {
            page-break-inside: avoid;
        }

        .rapor-note-card {
            border: 1px solid #E8E3DC;
            border-left: 4px solid #A62103;
            background: #FAF7F2;
            padding: 10px 12px;
            border-radius: 4px;
        }

        .rapor-note-card p {
            margin: 0;
            font-size: 10.5px;
            line-height: 1.55;
            color: #1f2937;
            white-space: pre-line;
        }

        .rapor-signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 24px;
            padding: 0 24px;
            page-break-inside: avoid;
        }

        .rapor-sig-col {
            width: 200px;
            text-align: center;
        }

        .rapor-sig-role {
            font-size: 10px;
            color: #4b5563;
            margin: 0;
            line-height: 1.4;
        }

        .rapor-sig-space {
            height: 54px;
        }

        .rapor-sig-name {
            font-size: 11px;
            font-weight: 700;
            color: #111827;
            border-top: 1px solid #374151;
            padding-top: 4px;
        }

        .rapor-sig-id {
            font-size: 9.5px;
            color: #6b7280;
            margin-top: 2px;
        }
    }
</style>
