@extends('layouts.appMurid')

@section('title', $kelas['nama'] . ' - Germ.id')
@section('page-title', 'Detail Kelas')

@section('content')
    @php
        $pengumuman = $pengumuman ?? [];
        $materi = $materi ?? [];
        $latihan = $latihan ?? [];
        $tasks = $tasks ?? [];
        $activities = collect($activities ?? []);

        $jumlahPengumuman = count($pengumuman);
        $jumlahMateri = count($materi);
        $jumlahTugas = count($tasks);
        $jumlahLatihan = count($latihan) + $jumlahTugas;

        $teacherInitials = collect(explode(' ', $kelas['pengajar'] ?? 'Guru'))
            ->map(fn($w) => strtoupper(substr($w, 0, 1)))
            ->take(2)
            ->join('') ?: 'GR';

        $upcomingItems = collect();
        foreach ($latihan as $ex) {
            if (empty($ex['is_completed']) && empty($ex['is_expired'])) {
                $upcomingItems->push([
                    'title' => $ex['title'],
                    'meta'  => ($ex['type'] ?? 'Latihan') . ' · ' . ($ex['questions'] ?? 0) . ' soal',
                    'url'   => route('murid.kelas.latihanDetail', ['id' => $kelas['id'], 'latihanId' => $ex['id']]),
                    'icon'  => 'bi-pencil-square',
                    'color' => '#15803d',
                ]);
            }
        }
        foreach ($tasks as $task) {
            if (empty($task['is_submitted'])) {
                $upcomingItems->push([
                    'title' => $task['title'],
                    'meta'  => 'Tugas · Tenggat: ' . ($task['deadline'] ?? '-'),
                    'url'   => route('murid.kelas.tugasDetail', ['id' => $kelas['id'], 'tugasId' => $task['id']]),
                    'icon'  => 'bi-clipboard-check',
                    'color' => '#A62103',
                ]);
            }
        }
    @endphp

    <div class="murid-dashboard kelas-detail-page">
        @if (session('error'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <a href="{{ route('murid.kelas.index') }}" class="kd-back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Kelas Saya
        </a>

        {{-- BANNER KELAS ALA GOOGLE CLASSROOM --}}
        <section class="kd-class-header">
            <div class="kd-class-header-main">
                <span class="kd-eyebrow">RUANG PEMBELAJARAN · STREAM</span>
                <h2>{{ $kelas['nama'] }}</h2>
                <p>{{ $kelas['deskripsi'] ?: 'Kelas pembelajaran bahasa Jerman aktif.' }}</p>

                <div class="kd-class-meta">
                    <a href="{{ route('murid.progress.classReport', $kelas['id']) }}"
                        style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;background:#fff;border:1.5px solid #f2e29f;color:#854d0e;border-radius:9999px;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 1px 4px rgba(0,0,0,.06);margin-right:6px;">
                        <i class="bi bi-bar-chart-line"></i>
                        <span>Lihat Progress Report</span>
                    </a>

                    <span class="kd-level-badge">CEFR {{ $kelas['level'] }}</span>

                </div>
            </div>

            <div class="kd-class-illustration" aria-hidden="true">
                <i class="bi bi-translate icon-theme-gold"></i>
            </div>
        </section>

        {{-- MENU TUNGGAL: STREAM --}}
        <nav class="kd-tabs" aria-label="Navigasi kelas">
            <span class="kd-tab is-active" style="cursor: default;">
                <i class="bi bi-chat-square-text me-1"></i>
                Stream
            </span>
        </nav>

        {{-- STREAM FEED ALA GOOGLE CLASSROOM --}}
        <section class="kd-tab-panel is-active" data-kd-panel="stream">
            <div class="kd-stream-layout">

                {{-- FEED UTAMA STREAM --}}
                <div class="kd-stream-feed">
                    <div class="kd-section-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
                        <div>
                            <span class="kd-section-kicker">PEMBARUAN KELAS</span>
                            <h3>Stream kelas</h3>
                            <p>Pengumuman, materi, latihan, kuis, dan tugas terbaru dari guru.</p>
                        </div>

                        {{-- Filter chip merah dengan teks putih --}}
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold kd-stream-filter active" data-filter="all" style="background:#591202;color:#FFFFFF;border:1.5px solid #F2BD1D;">Semua</button>
                            <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold kd-stream-filter" data-filter="announcement" style="background:#A62103;color:#FFFFFF;border:1.5px solid #A62103;">Pengumuman</button>
                            <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold kd-stream-filter" data-filter="material" style="background:#A62103;color:#FFFFFF;border:1.5px solid #A62103;">Materi</button>
                            <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold kd-stream-filter" data-filter="exercise" style="background:#A62103;color:#FFFFFF;border:1.5px solid #A62103;">Latihan / Kuis</button>
                            <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold kd-stream-filter" data-filter="assignment" style="background:#A62103;color:#FFFFFF;border:1.5px solid #A62103;">Tugas</button>
                        </div>
                    </div>

                    @forelse ($activities as $activity)
                        @if ($activity->type === 'announcement')
                            @php $post = $activity->data; @endphp
                            <article class="kd-post-card kd-post-announcement kd-stream-item" data-type="announcement">
                                <div class="kd-post-header">
                                    <div class="kd-post-author">
                                        <span class="kd-post-avatar">{{ $teacherInitials }}</span>
                                        <span>
                                            <strong>{{ $kelas['pengajar'] ?? 'Guru Bahasa Jerman' }}</strong>
                                            <small>Guru · {{ $post['tanggal'] ?? 'Baru dibagikan' }}</small>
                                        </span>
                                    </div>
                                    <span class="kd-post-type kd-type-announcement">
                                        <i class="bi bi-megaphone me-1"></i> Pengumuman
                                    </span>
                                </div>
                                <div class="kd-post-body">
                                    <h4>{{ $post['judul'] }}</h4>
                                    <p>{{ $post['isi'] }}</p>
                                </div>
                            </article>

                        @elseif ($activity->type === 'material')
                            @php $item = $activity->data; @endphp
                            <article class="kd-post-card kd-stream-item" data-type="material">
                                <div class="kd-post-header">
                                    <div class="kd-post-author">
                                        <span class="kd-post-avatar">{{ $teacherInitials }}</span>
                                        <span>
                                            <strong>{{ $kelas['pengajar'] ?? 'Guru Bahasa Jerman' }}</strong>
                                            <small>Guru memposting materi baru · {{ $item['tanggal'] ?? '' }}</small>
                                        </span>
                                    </div>
                                    <span class="kd-post-type kd-type-material">
                                        @if (!empty($item['has_youtube']))
                                            <i class="bi bi-play-circle me-1"></i> Materi Video
                                        @else
                                            <i class="bi bi-file-earmark-text me-1"></i> {{ $item['kategori'] ?? 'Materi' }}
                                        @endif
                                    </span>
                                </div>
                                <div class="kd-post-body">
                                    <h4>{{ $item['judul'] }}</h4>
                                    @if (!empty($item['deskripsi']))
                                        <p>{{ $item['deskripsi'] }}</p>
                                    @endif

                                    @if (!empty($item['has_youtube']) && !empty($item['youtube_embed']))
                                        <div class="kd-post-video-frame">
                                            <iframe src="{{ $item['youtube_embed'] }}"
                                                title="Video materi: {{ $item['judul'] }}"
                                                allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture;web-share"
                                                allowfullscreen loading="lazy"></iframe>
                                        </div>
                                    @endif

                                    @if (!empty($item['has_file']) && !empty($item['file_path']))
                                        @php
                                            $extClr = [
                                                'PDF'  => ['#fee2e2', '#dc2626'],
                                                'PPTX' => ['#fff7ed', '#ea580c'],
                                                'DOCX' => ['#eff6ff', '#2563eb'],
                                                'MP3'  => ['#f0fdf4', '#16a34a'],
                                                'WAV'  => ['#f0fdf4', '#16a34a'],
                                            ];
                                            $ec = $extClr[$item['file_ext'] ?? ''] ?? ['#f3f4f6', '#4b5563'];
                                        @endphp
                                        <div class="d-flex align-items-center gap-3 mt-3 p-2 px-3 rounded-3 border" style="background:#f8fafc;">
                                            <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                                style="width:36px;height:36px;background:{{ $ec[0] }};color:{{ $ec[1] }};font-size:10px;font-weight:800;">
                                                {{ $item['file_ext'] ?: 'FILE' }}
                                            </div>
                                            <div class="flex-grow-1 min-w-0">
                                                <strong class="d-block text-truncate" style="font-size:12.5px;color:#0D090B;">{{ $item['judul'] }}</strong>
                                                <span class="d-block text-truncate text-muted" style="font-size:11px;">{{ $item['file_name'] }}</span>
                                            </div>
                                            <a href="{{ $item['file_path'] }}" target="_blank"
                                                class="btn btn-sm btn-dark flex-shrink-0" style="font-size:11.5px;">
                                                <i class="bi bi-download me-1"></i> Unduh
                                            </a>
                                        </div>
                                    @endif

                                    <div class="mt-3 d-flex justify-content-end">
                                        <a href="{{ route('murid.kelas.materiDetail', ['id' => $kelas['id'], 'materiId' => $item['id']]) }}"
                                            class="kd-work-action">
                                            Buka Materi <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>

                        @elseif ($activity->type === 'exercise')
                            @php $ex = $activity->data; @endphp
                            <article class="kd-post-card kd-stream-item" data-type="exercise">
                                <div class="kd-post-header">
                                    <div class="kd-post-author">
                                        <span class="kd-post-avatar">{{ $teacherInitials }}</span>
                                        <span>
                                            <strong>{{ $kelas['pengajar'] ?? 'Guru Bahasa Jerman' }}</strong>
                                            <small>Guru memposting aktivitas baru · {{ $ex['date'] ?? 'Baru ditambahkan' }}</small>
                                        </span>
                                    </div>
                                    <span class="kd-post-type kd-type-exercise">
                                        <i class="bi bi-pencil-square me-1"></i> {{ $ex['type'] ?? 'Latihan' }}
                                    </span>
                                </div>
                                <div class="kd-post-body">
                                    <h4>{{ $ex['title'] }}</h4>
                                    <p>{{ $ex['description'] }}</p>
                                    <div class="kd-exercise-metrics">
                                        <div><small>Jumlah soal</small><strong>{{ $ex['questions'] ?? '—' }}</strong></div>
                                        <div><small>Nilai maksimal</small><strong>{{ $ex['total_points'] ?? 100 }} poin</strong></div>
                                        <div><small>Durasi</small><strong>{{ $ex['duration'] ?? '—' }}</strong></div>
                                        <div><small>Kesempatan</small><strong>{{ $ex['attempts'] ?? '—' }}</strong></div>
                                    </div>
                                    <div class="kd-exercise-footer">
                                        <span>{{ $ex['status'] ?? 'Aktivitas tersedia' }}</span>
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            @if (!empty($ex['is_completed']))
                                                <a href="{{ route('murid.kelas.latihanDetail', ['id' => $kelas['id'], 'latihanId' => $ex['id'], 'mode' => 'review']) }}"
                                                    class="kd-work-action">
                                                    Review Hasil <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                                @if (!empty($ex['can_retry']))
                                                    <a href="{{ route('murid.kelas.latihanDetail', ['id' => $kelas['id'], 'latihanId' => $ex['id']]) }}"
                                                        class="kd-work-action" style="background:#F2BD1D;color:#0D090B;">
                                                        Kerjakan Ulang <i class="bi bi-arrow-repeat ms-1"></i>
                                                    </a>
                                                @endif
                                            @if (!empty($ex['is_expired']))
                                                <span class="kd-work-action" aria-disabled="true" style="opacity:.65;cursor:not-allowed;">
                                                    Tenggat latihan lewat
                                                </span>
                                            @endif
                                            @else
                                            @if (!empty($ex['is_expired']))
                                                <span class="kd-work-action" aria-disabled="true" style="opacity:.65;cursor:not-allowed;">
                                                    Tenggat latihan lewat
                                                </span>
                                            @else
                                                <a href="{{ route('murid.kelas.latihanDetail', ['id' => $kelas['id'], 'latihanId' => $ex['id']]) }}"
                                                    class="kd-work-action">
                                                    Kerjakan <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                            @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>

                        @elseif ($activity->type === 'assignment')
                            @php
                                $task = $activity->data;
                                $isSub = $task['is_submitted'] ?? false;
                            @endphp
                            <article class="kd-post-card kd-exercise-post kd-stream-item" data-type="assignment">
                                <div class="kd-post-header">
                                    <div class="kd-post-author">
                                        <span class="kd-post-icon"
                                            style="background:#fef2f2;color:#A62103;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;font-size:18px;">
                                            <i class="bi bi-clipboard-check"></i>
                                        </span>
                                        <span>
                                            <strong>{{ $kelas['pengajar'] ?? 'Guru Bahasa Jerman' }}</strong>
                                            <small>Guru memposting tugas baru · Tenggat: {{ $task['deadline'] }}</small>
                                        </span>
                                    </div>
                                    <span class="kd-post-type" style="background:#fef2f2;color:#A62103;">
                                        <i class="bi bi-clipboard-check me-1"></i> Tugas
                                    </span>
                                </div>
                                <div class="kd-post-body">
                                    <h4>{{ $task['title'] }}</h4>
                                    <p>{{ $task['description'] }}</p>
                                    <div class="kd-exercise-metrics">
                                        <div><small>Format Berkas</small><strong>{{ str_replace([', ', ','], ', ', $task['allowed_types'] ?? 'PDF, DOCX') }}</strong></div>
                                        <div><small>Nilai Maksimal</small><strong>{{ $task['max_points'] ?? 100 }} poin</strong></div>
                                        <div><small>Batas Ukuran</small><strong>{{ $task['max_size'] ?? '10 MB' }}</strong></div>
                                        <div>
                                            <small>Status Kamu</small>
                                            <strong style="color:{{ $isSub ? '#15803d' : '#D99B00' }};">
                                                {{ $task['status'] ?? 'Belum Dikumpulkan' }}
                                            </strong>
                                        </div>
                                    </div>
                                    <div class="kd-exercise-footer">
                                        <span>{{ $isSub ? 'Berkas telah dikumpulkan' : 'Unggah berkas jawabanmu sebelum tenggat' }}</span>
                                        <a href="{{ route('murid.kelas.tugasDetail', ['id' => $kelas['id'], 'tugasId' => $task['id']]) }}"
                                            class="kd-work-action">
                                            {{ $isSub ? 'Lihat Tugas' : 'Kumpulkan Tugas' }} <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endif
                    @empty
                        <div style="text-align:center;padding:48px 24px;color:#94a3b8;">
                            <div style="font-size:48px;margin-bottom:12px;"><i class="bi bi-inbox icon-theme-muted"></i></div>
                            <p>Belum ada pengumuman, materi, latihan, atau tugas di kelas ini.</p>
                        </div>
                    @endforelse

                    <div id="kdStreamFilterEmpty" style="display:none;text-align:center;padding:40px 24px;color:#64748b;background:#fff;border:1px dashed #E8E3DC;border-radius:14px;">
                        <i class="bi bi-filter-circle fs-2 d-block mb-2 icon-theme-gold"></i>
                        <p class="mb-0">Belum ada item untuk kategori ini di Stream.</p>
                    </div>
                </div>

                {{-- SIDEBAR KANAN: MENDATANG --}}
                <aside class="kd-stream-sidebar">
                    <section class="kd-side-card">
                        <div class="kd-side-card-heading">
                            <span class="kd-side-icon"><i class="bi bi-calendar-check icon-theme-brown"></i></span>
                            <h3>Mendatang</h3>
                        </div>

                        @if ($upcomingItems->isNotEmpty())
                            <div class="d-flex flex-column gap-2 mt-2">
                                @foreach ($upcomingItems->take(4) as $up)
                                    <a href="{{ $up['url'] }}"
                                        class="d-flex align-items-start gap-2 p-2 rounded-3 border text-decoration-none"
                                        style="background: #FAF7F2; border-color: #E8E3DC !important; color: #0D090B;">
                                        <i class="bi {{ $up['icon'] }} mt-1 flex-shrink-0" style="color: {{ $up['color'] }};"></i>
                                        <div class="min-w-0">
                                            <strong class="d-block text-truncate" style="font-size: 13px;">{{ $up['title'] }}</strong>
                                            <small class="text-muted d-block" style="font-size: 11.5px;">{{ $up['meta'] }}</small>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="mb-0">Hore! Semua latihan dan tugas yang tersedia sudah kamu kerjakan.</p>
                        @endif
                    </section>
                </aside>

            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterBtns = document.querySelectorAll('.kd-stream-filter');
        const items = document.querySelectorAll('.kd-stream-item');
        const emptyBox = document.getElementById('kdStreamFilterEmpty');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const target = this.dataset.filter;

                filterBtns.forEach(b => {
                    b.classList.remove('active');
                    b.style.background = '#A62103';
                    b.style.color = '#FFFFFF';
                    b.style.borderColor = '#A62103';
                });
                this.classList.add('active');
                this.style.background = '#591202';
                this.style.color = '#FFFFFF';
                this.style.borderColor = '#F2BD1D';

                let visible = 0;
                items.forEach(item => {
                    const match = target === 'all' || item.dataset.type === target;
                    item.style.display = match ? '' : 'none';
                    if (match) visible++;
                });

                if (emptyBox && items.length > 0) {
                    emptyBox.style.display = visible === 0 ? 'block' : 'none';
                }
            });
        });
    });
</script>
@endpush
