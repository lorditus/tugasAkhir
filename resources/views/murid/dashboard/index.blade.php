@extends('layouts.appMurid')

@section('title', 'Dashboard Murid - Germ.id')
@section('page-title', 'Dashboard')

@section('content')
    <div class="murid-dashboard">

        <section class="murid-welcome">
            <div>
                <span class="murid-eyebrow">DASHBOARD MURID</span>
                <h2>Hallo, {{ $student->username }}!</h2>
                <p>
                    Siap melanjutkan perjalanan belajar bahasa Jerman hari ini?
                </p>

                <div class="murid-level">
                    <span>Level pembelajaran</span>
                    <strong>A1 · Beginner</strong>
                </div>
            </div>

            <div class="murid-welcome-icon"><i class="bi bi-translate icon-theme-gold"></i></div>
        </section>

        <section class="murid-stat-grid">

            <article class="murid-stat-card">
                <div class="murid-stat-icon"><i class="bi bi-journal-bookmark icon-theme-brown"></i></div>
                <span>Kelas Saya</span>
                <strong>{{ $totalClasses }}</strong>
                <small>Kelas yang diikuti</small>
            </article>

            <article class="murid-stat-card">
                <div class="murid-stat-icon"><i class="bi bi-check-circle-fill icon-theme-gold"></i></div>
                <span>Aktivitas Selesai</span>
                <strong>{{ $totalCompleted }}</strong>
                <small>Dari {{ $totalActivities }} aktivitas</small>
            </article>

            <article class="murid-stat-card">
                <div class="murid-stat-icon"><i class="bi bi-award icon-theme-red"></i></div>
                <span>Rata-rata Nilai</span>
                <strong>{{ $averageScore !== null ? $averageScore : '—' }}</strong>
                <small>Nilai pembelajaran</small>
            </article>

            <article class="murid-stat-card">
                <div class="murid-stat-icon"><i class="bi bi-bar-chart-line icon-theme-dark"></i></div>
                <span>Progres Belajar</span>
                <strong>{{ $progressPercent }}%</strong>
                <div class="murid-progress-track">
                    <div class="murid-progress-fill" style="width: {{ $progressPercent }}%;"></div>
                </div>
            </article>

        </section>

        <div class="murid-dashboard-grid">

            {{-- AKTIVITAS MENDATANG --}}
            <section class="murid-panel">
                <div class="murid-panel-heading">
                    <div>
                        <h3>Aktivitas Mendatang</h3>
                        <p>Latihan dan tugas yang perlu kamu selesaikan.</p>
                    </div>

                    <span class="murid-count">{{ count($upcomingActivities) }} aktivitas</span>
                </div>

                <div class="murid-activity-list">
                    @forelse ($upcomingActivities as $act)
                        <article class="murid-activity">
                            <div class="murid-activity-icon {{ $act['icon'] }}">
                                {{ $act['symbol'] }}
                            </div>

                            <div class="murid-activity-info">
                                <strong>{{ $act['title'] }}</strong>
                                <span>{{ $act['class'] }} · {{ $act['type'] }}</span>
                                <small>Tenggat: {{ $act['deadline'] }}</small>
                            </div>

                            <a href="{{ $act['url'] }}" class="murid-status pending" style="text-decoration: none;">
                                Kerjakan <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </article>
                    @empty
                        <div style="padding: 24px; text-align: center; color: var(--murid-gray, #888); font-size: 14px;">
                            <i class="bi bi-check-circle-fill icon-theme-gold me-1"></i> Tidak ada aktivitas atau tugas yang tertunda. Kerja bagus!
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- LANJUTKAN BELAJAR --}}
            <section class="murid-panel murid-course-panel">
                <div class="murid-panel-heading">
                    <div>
                        <h3>Kelas & Materi Saya</h3>
                        <p>Kelas yang sedang kamu ikuti.</p>
                    </div>
                </div>

                @if($classrooms->isNotEmpty())
                    @php $firstClass = $classrooms->first(); @endphp
                    <div class="murid-course-card">
                        <div class="murid-course-banner">
                            <span>{{ strtoupper($firstClass->name) }}</span>
                            <span class="murid-course-flag"><i class="bi bi-translate"></i></span>
                        </div>

                        <div class="murid-course-content">
                            <h4>{{ $firstClass->name }}</h4>
                            <p>{{ $firstClass->description ?: 'Kelas pembelajaran bahasa Jerman aktif.' }}</p>

                            <div class="murid-course-progress">
                                <span>Kode Kelas</span>
                                <strong>{{ $firstClass->class_code }}</strong>
                            </div>

                            <a href="{{ route('murid.kelas.kelasDetail', $firstClass->id) }}" class="murid-primary-button" style="text-decoration: none; margin-top: 14px; display: inline-block; text-align: center;">
                                Masuk Kelas <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                @else
                    <div style="padding: 30px; text-align: center; color: #888;">
                        <p>Kamu belum bergabung dengan kelas manapun.</p>
                        <a href="{{ route('murid.kelas.index') }}" class="murid-primary-button" style="text-decoration: none; display: inline-block; margin-top: 10px;">
                            Cari Kelas <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                @endif
            </section>

        </div>

        {{-- PENGUMUMAN DARI GURU --}}
        <section class="murid-panel" style="margin-top: 24px;">
            <div class="murid-panel-heading">
                <div>
                    <h3>Pengumuman Kelas</h3>
                    <p>Informasi dan pembaruan penting yang dibagikan oleh guru.</p>
                </div>
                <span class="murid-count">{{ count($announcements) }} pengumuman</span>
            </div>

            @forelse ($announcements as $ann)
                <div class="murid-announcement" style="margin-bottom: 14px; border: 1px solid #eef0f2; border-radius: 12px; padding: 18px;">
                    <div class="murid-announcement-icon" style="flex-shrink: 0;"><i class="bi bi-megaphone-fill icon-theme-gold"></i></div>
                    <div style="flex: 1;">
                        <span class="murid-eyebrow">{{ strtoupper($ann['kelas_nama']) }} · {{ $ann['tanggal'] }}</span>
                        <h4 style="margin: 4px 0 8px; font-size: 16px; font-weight: 700;">{{ $ann['judul'] }}</h4>
                        <p style="margin: 0; color: #555; font-size: 14px; line-height: 1.5;">{{ $ann['isi'] }}</p>
                    </div>
                </div>
            @empty
                <div style="padding: 26px; text-align: center; color: #888; font-size: 14px;">
                    Belum ada pengumuman terbaru dari guru di kelasmu.
                </div>
            @endforelse
        </section>

    </div>
@endsection
