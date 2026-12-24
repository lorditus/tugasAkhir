@extends('layouts.appMurid')

@section('title', 'To-do & Aktivitas - Germ.id')
@section('page-title', 'To-do')

@section('content')
    @php
        $jumlahBelum = 0;
        $jumlahProses = 0;
        $jumlahSelesai = 0;

        foreach ($kelasList as $kelas) {
            foreach ($kelas['aktivitas'] as $aktivitas) {
                if ($aktivitas['status'] === 'belum') {
                    $jumlahBelum++;
                } elseif ($aktivitas['status'] === 'proses') {
                    $jumlahProses++;
                } else {
                    $jumlahSelesai++;
                }
            }
        }
    @endphp

    <div class="latihan-page">
        <section class="latihan-welcome">
            <div class="latihan-welcome-content">
                <span class="latihan-eyebrow">RUANG BELAJAR</span>
                <h2>Aktivitas & Tugas Kelas</h2>
                <p>
                    Pantau semua latihan, kuis, dan tugas upload berkas dari kelasmu.
                    Selesaikan tepat waktu sebelum tenggat berakhir.
                </p>
            </div>
        </section>

        <section class="latihan-summary" aria-label="Ringkasan aktivitas">
            <article class="latihan-summary-card">
                <div class="latihan-summary-icon icon-belum">
                    <i data-lucide="clipboard-list"></i>
                </div>
                <div>
                    <span>Belum dikerjakan</span>
                    <strong>{{ $jumlahBelum }}</strong>
                </div>
            </article>

            <article class="latihan-summary-card">
                <div class="latihan-summary-icon icon-proses">
                    <i data-lucide="clock-3"></i>
                </div>
                <div>
                    <span>Sedang dikerjakan</span>
                    <strong>{{ $jumlahProses }}</strong>
                </div>
            </article>

            <article class="latihan-summary-card">
                <div class="latihan-summary-icon icon-selesai">
                    <i data-lucide="check-circle-2"></i>
                </div>
                <div>
                    <span>Selesai</span>
                    <strong>{{ $jumlahSelesai }}</strong>
                </div>
            </article>
        </section>

        <section class="latihan-main-panel">
            <div class="latihan-panel-heading">
                <div>
                    <h3>Daftar Aktivitas & Tugas</h3>
                    <p>Pilih aktivitas berdasarkan kelas, jenis penugasan, dan status pengerjaan.</p>
                </div>
            </div>

            <div class="latihan-tabs" role="tablist" aria-label="Kategori aktivitas">
                <button type="button" class="latihan-tab is-active" data-tab="aktif" role="tab" aria-selected="true">
                    Aktif
                    <span>{{ $jumlahBelum + $jumlahProses }}</span>
                </button>

                <button type="button" class="latihan-tab" data-tab="selesai" role="tab" aria-selected="false">
                    Selesai
                    <span>{{ $jumlahSelesai }}</span>
                </button>
            </div>

            <div class="latihan-toolbar">
                <label class="latihan-search">
                    <i data-lucide="search"></i>
                    <input type="search" id="latihanSearch" placeholder="Cari aktivitas, tugas, atau kelas..."
                        aria-label="Cari aktivitas atau kelas">
                </label>

                <label class="latihan-filter">
                    <span class="sr-only">Filter status</span>
                    <select id="latihanStatusFilter">
                        <option value="semua">Semua status</option>
                        <option value="belum">Belum dikerjakan</option>
                        <option value="proses">Sedang dikerjakan</option>
                        <option value="terlambat">Terlambat</option>
                    </select>
                </label>

                <label class="latihan-filter">
                    <span class="sr-only">Filter jenis aktivitas</span>
                    <select id="latihanTypeFilter">
                        <option value="semua">Semua jenis</option>
                        <option value="Tugas">Tugas (Upload Berkas)</option>
                        <option value="Latihan">Latihan</option>
                        <option value="Kuis">Kuis</option>
                        <option value="Evaluasi">Evaluasi</option>
                    </select>
                </label>
            </div>

            <div class="latihan-class-list">
                @foreach ($kelasList as $kelas)
                    <section class="latihan-class-group" data-class-group
                        data-class-name="{{ strtolower($kelas['nama']) }}">

                        <button type="button" class="latihan-class-toggle" aria-expanded="false"
                            aria-controls="latihan-class-{{ $kelas['id'] }}">
                            <span class="latihan-class-symbol">
                                <i data-lucide="graduation-cap"></i>
                            </span>

                            <span class="latihan-class-info">
                                <strong>{{ $kelas['nama'] }}</strong>
                                <small>{{ $kelas['pengajar'] }} · CEFR {{ $kelas['level'] }}</small>
                            </span>

                            <span class="latihan-class-count">
                                {{ count($kelas['aktivitas']) }} aktivitas
                            </span>

                            <i data-lucide="chevron-down" class="latihan-chevron"></i>
                        </button>

                        <div class="latihan-class-content" id="latihan-class-{{ $kelas['id'] }}" hidden>
                            @foreach ($kelas['aktivitas'] as $aktivitas)
                                @php
                                    $isTask = ($aktivitas['jenis'] ?? '') === 'Tugas';
                                    try {
                                        $tenggat = \Carbon\Carbon::parse($aktivitas['tenggat']);
                                    } catch (\Exception $e) {
                                        $tenggat = \Carbon\Carbon::now()->addDays(7);
                                    }
                                    $terlambat = ($aktivitas['terlambat'] ?? false)
                                        || ($aktivitas['status'] !== 'selesai' && $tenggat->isPast());

                                    $statusTampil = $terlambat ? 'terlambat' : $aktivitas['status'];

                                    $statusLabel = [
                                        'belum' => 'Belum dikerjakan',
                                        'proses' => ($isTask ? 'Menunggu Penilaian' : 'Sedang dikerjakan'),
                                        'selesai' => 'Selesai',
                                        'terlambat' => $aktivitas['status'] === 'selesai'
                                            ? ($isTask ? 'Dikumpulkan Terlambat' : 'Dikerjakan Terlambat')
                                            : (($isTask && ($aktivitas['terlambat'] ?? false)) ? 'Dikumpulkan Terlambat' : 'Tenggat Lewat'),
                                    ][$statusTampil];
                                @endphp

                                <article class="latihan-activity" data-activity
                                    data-title="{{ strtolower($aktivitas['judul']) }}"
                                    data-class="{{ strtolower($kelas['nama']) }}" data-status="{{ $statusTampil }}"
                                    data-type="{{ $aktivitas['jenis'] }}"
                                    data-tab="{{ $aktivitas['status'] === 'selesai' ? 'selesai' : 'aktif' }}">

                                    <div class="latihan-activity-icon jenis-{{ strtolower($aktivitas['jenis']) }}"
                                         style="{{ $isTask ? 'background:#fee2e2;color:#ef4444;' : '' }}">
                                        <i data-lucide="{{ $aktivitas['ikon'] }}"></i>
                                    </div>

                                    <div class="latihan-activity-body">
                                        <div class="latihan-activity-title-row">
                                            <h4>{{ $aktivitas['judul'] }}</h4>

                                            <span class="latihan-type-badge"
                                                  style="{{ $isTask ? 'background:#fee2e2;color:#b91c1c;' : '' }}">
                                                {{ $aktivitas['jenis'] }}
                                            </span>
                                        </div>

                                        <p class="latihan-activity-description">
                                            {{ $aktivitas['deskripsi'] }}
                                        </p>

                                        <div class="latihan-activity-meta">
                                            @if ($isTask)
                                                <span>
                                                    <i data-lucide="file-up"></i>
                                                    {{ $aktivitas['percobaan'] }}
                                                </span>
                                                <span>
                                                    <i data-lucide="award"></i>
                                                    Maks. 100 Poin
                                                </span>
                                            @else
                                                <span>
                                                    <i data-lucide="list-check"></i>
                                                    {{ $aktivitas['soal'] }} soal
                                                </span>
                                                <span>
                                                    <i data-lucide="timer"></i>
                                                    {{ $aktivitas['durasi'] }} menit
                                                </span>
                                                <span>
                                                    <i data-lucide="repeat"></i>
                                                    {{ $aktivitas['percobaan'] }}
                                                </span>
                                            @endif
                                        </div>

                                        @if ($terlambat && ($aktivitas['terlambat'] ?? false))
                                            <div class="latihan-completed-info">
                                                <span>
                                                    <i data-lucide="clock-alert"></i>
                                                    {{ $isTask ? 'Dikumpulkan terlambat' : 'Dikerjakan terlambat' }} {{ $aktivitas['tanggal_selesai'] }}
                                                </span>
                                                @if ($aktivitas['nilai'] !== null)
                                                    <strong>Nilai: {{ $aktivitas['nilai'] }}</strong>
                                                @endif
                                            </div>
                                        @elseif ($aktivitas['status'] === 'selesai')
                                            <div class="latihan-completed-info">
                                                <span>
                                                    <i data-lucide="calendar-check"></i>
                                                    Selesai {{ $aktivitas['tanggal_selesai'] }}
                                                </span>
                                                <strong>Nilai: {{ $aktivitas['nilai'] }}</strong>
                                            </div>
                                        @else
                                            <div class="latihan-deadline {{ $terlambat ? 'is-late' : '' }}">
                                                <i data-lucide="{{ $terlambat ? 'alert-circle' : 'calendar-clock' }}"></i>
                                                <span>
                                                    Tenggat:
                                                    {{ $tenggat->translatedFormat('d M Y, H:i') }}
                                                </span>

                                                @if ($terlambat)
                                                    <strong>Terlambat</strong>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <div class="latihan-activity-action">
                                        <span class="latihan-status status-{{ $statusTampil }}">
                                            {{ $statusLabel }}
                                        </span>

                                        @if ($aktivitas['status'] === 'selesai')
                                            <a href="{{ $aktivitas['url'] }}"
                                               class="latihan-action-button is-secondary" style="text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                                                Lihat hasil
                                                <i data-lucide="arrow-up-right"></i>
                                            </a>
                                        @elseif ($terlambat && !$isTask)
                                            <span class="latihan-action-button is-secondary" aria-disabled="true" style="opacity:.6;cursor:not-allowed;">
                                                Tenggat lewat
                                            </span>
                                        @else
                                            <a href="{{ $aktivitas['url'] }}"
                                               class="latihan-action-button" style="text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                                                @if ($isTask)
                                                    {{ $aktivitas['status'] === 'proses' ? 'Lihat Tugas' : 'Kumpulkan Tugas' }}
                                                @else
                                                    {{ $aktivitas['status'] === 'proses' ? 'Lanjutkan' : 'Mulai' }}
                                                @endif
                                                <i data-lucide="arrow-right"></i>
                                            </a>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="latihan-empty-state" id="latihanEmpty" hidden>
                <i data-lucide="search-x"></i>
                <h4>Aktivitas tidak ditemukan</h4>
                <p>Coba ubah kata pencarian atau filter yang kamu gunakan.</p>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide) {
                lucide.createIcons();
            }

            const tabs = document.querySelectorAll('.latihan-tab');
            const groups = document.querySelectorAll('[data-class-group]');
            const activities = document.querySelectorAll('[data-activity]');
            const search = document.getElementById('latihanSearch');
            const statusFilter = document.getElementById('latihanStatusFilter');
            const typeFilter = document.getElementById('latihanTypeFilter');
            const emptyState = document.getElementById('latihanEmpty');

            let activeTab = 'aktif';

            document.querySelectorAll('.latihan-class-toggle').forEach(function(button) {
                button.addEventListener('click', function() {
                    const content = document.getElementById(
                        button.getAttribute('aria-controls')
                    );
                    const isExpanded = button.getAttribute('aria-expanded') === 'true';

                    button.setAttribute('aria-expanded', String(!isExpanded));
                    content.hidden = isExpanded;
                });
            });

            function updateActivities() {
                const keyword = search.value.trim().toLowerCase();
                const selectedStatus = statusFilter.value;
                const selectedType = typeFilter.value;
                let visibleActivities = 0;

                activities.forEach(function(activity) {
                    const matchesTab = activity.dataset.tab === activeTab;
                    const matchesSearch =
                        activity.dataset.title.includes(keyword) ||
                        activity.dataset.class.includes(keyword);

                    const matchesStatus =
                        selectedStatus === 'semua' ||
                        activity.dataset.status === selectedStatus;

                    const matchesType =
                        selectedType === 'semua' ||
                        activity.dataset.type === selectedType;

                    const visible =
                        matchesTab && matchesSearch && matchesStatus && matchesType;

                    activity.hidden = !visible;

                    if (visible) {
                        visibleActivities++;
                    }
                });

                groups.forEach(function(group) {
                    const content = group.querySelector('.latihan-class-content');
                    const toggle = group.querySelector('.latihan-class-toggle');
                    const hasVisibleActivity = Array.from(
                        group.querySelectorAll('[data-activity]')
                    ).some(function(activity) {
                        return !activity.hidden;
                    });

                    group.hidden = !hasVisibleActivity;

                    // Buka otomatis saat ada hasil pencarian/filter.
                    if (keyword || selectedStatus !== 'semua' || selectedType !== 'semua') {
                        content.hidden = !hasVisibleActivity;
                        toggle.setAttribute('aria-expanded', String(hasVisibleActivity));
                    } else if (!hasVisibleActivity) {
                        content.hidden = true;
                        toggle.setAttribute('aria-expanded', 'false');
                    }
                });

                emptyState.hidden = visibleActivities > 0;
            }

            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    activeTab = tab.dataset.tab;

                    tabs.forEach(function(item) {
                        const selected = item === tab;
                        item.classList.toggle('is-active', selected);
                        item.setAttribute('aria-selected', String(selected));
                    });

                    // Reset status agar tab Selesai tidak terfilter oleh status aktif.
                    statusFilter.value = 'semua';
                    updateActivities();
                });
            });

            search.addEventListener('input', updateActivities);
            statusFilter.addEventListener('change', updateActivities);
            typeFilter.addEventListener('change', updateActivities);

            updateActivities();
        });
    </script>
@endpush
