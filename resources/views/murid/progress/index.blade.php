@extends('layouts.appMurid')

@section('title', 'Progress Belajar')
@section('page-title', 'Progress Belajar')

@section('content')
    <div class="progress-page">

        {{-- HEADER --}}
        <section class="progress-welcome">
            <div class="progress-welcome-text">
                <span class="progress-eyebrow">DEIN LERNWEG</span>
                <h2>Perjalanan belajarmu! <span>✦</span></h2>
                <p>
                    Setiap langkah kecil membawamu lebih dekat untuk
                    menguasai bahasa Jerman.
                </p>
            </div>

            <div class="progress-welcome-icon" aria-hidden="true">
                <span><i class="bi bi-bullseye icon-theme-red"></i></span>
                <div class="welcome-spark spark-one">✦</div>
                <div class="welcome-spark spark-two">✦</div>
            </div>
        </section>

        {{-- STATISTIK REAL DARI DB --}}
        <section class="progress-stat-grid">
            <article class="progress-stat-card stat-material">
                <div class="progress-stat-top">
                    <span class="progress-stat-icon"><i class="bi bi-book-fill icon-theme-brown"></i></span>
                    <span class="progress-stat-caption">Materi Selesai</span>
                </div>
                <h3>{{ $completedMaterials }} <span>/ {{ $totalMaterials }}</span></h3>
                <p>Materi telah diselesaikan</p>
                <div class="stat-progress-track">
                    <div style="width: {{ $totalMaterials > 0 ? round(($completedMaterials / $totalMaterials) * 100) : 0 }}%"></div>
                </div>
            </article>

            <article class="progress-stat-card stat-exercise">
                <div class="progress-stat-top">
                    <span class="progress-stat-icon"><i class="bi bi-pencil-square icon-theme-red"></i></span>
                    <span class="progress-stat-caption">Aktivitas</span>
                </div>
                <h3>{{ $completedExercises }} <span>/ {{ $totalExercises }}</span></h3>
                <p>Latihan & kuis dikerjakan</p>
                <div class="stat-progress-track">
                    <div style="width: {{ $totalExercises > 0 ? round(($completedExercises / $totalExercises) * 100) : 0 }}%"></div>
                </div>
            </article>

            <article class="progress-stat-card stat-concept">
                <div class="progress-stat-top">
                    <span class="progress-stat-icon"><i class="bi bi-star-fill icon-theme-gold"></i></span>
                    <span class="progress-stat-caption">Rata-rata Nilai</span>
                </div>
                <h3>{{ $avgScore ?: '-' }} <span>poin</span></h3>
                <p>Nilai rata-rata pengerjaan</p>
                <div class="stat-progress-track">
                    <div style="width: {{ $avgScore ?: 0 }}%"></div>
                </div>
            </article>

            <article class="progress-stat-card stat-review">
                <div class="progress-stat-top">
                    <span class="progress-stat-icon"><i class="bi bi-building icon-theme-dark"></i></span>
                    <span class="progress-stat-caption">Kelas Aktif</span>
                </div>
                <h3>{{ $classrooms->count() }} <span>kelas</span></h3>
                <p>Kelas yang sedang kamu ikuti</p>
                <div class="stat-progress-track">
                    <div style="width: 100%"></div>
                </div>
            </article>
        </section>

        {{-- PETA PERJALANAN MATERI --}}
        <div class="progress-main-grid progress-main-grid-single">
            <section class="progress-panel journey-map-panel">
                <div class="progress-panel-header">
                    <div>
                        <span class="progress-section-eyebrow">LANGKAH DEMI LANGKAH</span>
                        <h3>Peta perjalanan materi belajar</h3>
                        <p>Pantau seluruh materi dari kelasmu yang telah dan sedang dipelajari.</p>
                    </div>
                    <span class="journey-map-decoration"><i class="bi bi-map icon-theme-gold"></i></span>
                </div>

                <div class="journey-map-list">
                    @forelse ($journeySteps as $step)
                        <article class="journey-step {{ $step['status_class'] }}">
                            <div class="journey-step-marker">
                                @if ($step['status_class'] === 'step-completed')
                                    <i class="bi bi-check-lg"></i>
                                @else
                                    <span>{{ $step['index'] }}</span>
                                @endif
                            </div>

                            <div class="journey-step-content">
                                <div class="journey-step-heading">
                                    <span class="journey-step-number">{{ $step['class_name'] }} · MATERI {{ $step['index'] }}</span>
                                    <span class="journey-status {{ $step['badge_class'] }}">
                                        {{ $step['status_text'] }}
                                    </span>
                                </div>
                                <h4>{{ $step['title'] }}</h4>
                                <p>{{ $step['description'] }}</p>
                                <div class="journey-step-footer">
                                    <span><i class="bi bi-book me-1"></i> {{ $step['category'] }}</span>
                                    @if ($step['percent'] > 0)
                                        <span>Progress {{ $step['percent'] }}%</span>
                                    @else
                                        <span>Belum dibuka</span>
                                    @endif
                                </div>
                                @if ($step['percent'] > 0 && $step['percent'] < 100)
                                    <div class="journey-step-progress">
                                        <div style="width: {{ $step['percent'] }}%"></div>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p style="padding: 24px; color: #64748b;">Belum ada materi dari kelasmu.</p>
                    @endforelse
                </div>
            </section>


        </div>

        {{-- DAFTAR RAPOR PER KELAS --}}
        <section class="progress-panel">
            <div class="progress-panel-header">
                <div>
                    <span class="progress-section-eyebrow">DOKUMEN RESMI</span>
                    <h3>Laporan Progress per Kelas</h3>
                    <p>Pilih kelas untuk melihat rincian capaian belajar, rekapitulasi nilai, dan catatan resmi guru.</p>
                </div>
                <span class="category-header-icon"><i class="bi bi-file-earmark-bar-graph icon-theme-brown"></i></span>
            </div>

            <div class="row g-3 mt-2">
                @forelse ($classrooms as $cls)
                    @php
                        $hasReport = isset($classReports[$cls->id]);
                    @endphp
                    <div class="col-12 col-md-6 col-xl-4">
                    <div class="h-100" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; gap: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                <span style="font-size: 11px; font-weight: 700; color: #a16207; background: #fef9c3; padding: 3px 8px; border-radius: 6px;">CEFR {{ $cls->level }}</span>
                                <span style="font-size: 11px; font-weight: 600; color: {{ $hasReport ? '#15803d' : '#64748b' }};">
                                    <i class="bi {{ $hasReport ? 'bi-check-circle-fill' : 'bi-circle-fill' }} me-1"></i>
                                    {{ $hasReport ? 'Rapor Diterbitkan' : 'Tersedia Real-time' }}
                                </span>
                            </div>
                            <h4 style="margin: 0 0 6px; font-size: 16px; color: #1e293b;">{{ $cls->name }}</h4>
                            <p style="margin: 0; font-size: 13px; color: #64748b; line-height: 1.5;">
                                {{ \Illuminate\Support\Str::limit($cls->description ?? 'Kelas pembelajaran bahasa Jerman.', 80) }}
                            </p>
                        </div>

                        <a href="{{ route('murid.progress.classReport', $cls->id) }}" class="mission-button" style="text-decoration: none; text-align: center; display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%;">
                            <span>Buka Progress Report</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p style="color: #64748b; padding: 20px;">Kamu belum bergabung dengan kelas manapun.</p>
                    </div>
                @endforelse
            </div>
        </section>

    </div>
@endsection
