@extends('layouts.app')

@section('title', 'Progress')
@section('page-title', 'Progress')

@section('content')

    <section class="page-header">
        <div>
            <span class="section-label">PEMBELAJARAN</span>

            <h2>Progress Siswa</h2>

            <p>
                Pantau perkembangan dan buat progress report
                siswa berdasarkan kelas yang Anda ajar.
            </p>
        </div>
    </section>


    <section class="progress-class-section">

        <div class="progress-class-header">
            <div>
                <h3>Kelas Saya</h3>
                <p>
                    Pilih kelas untuk melihat progress peserta didik.
                </p>
            </div>
        </div>


        <div class="progress-class-grid">

            @forelse ($classes as $class)
                @php
                    $studentCount = $class->class_members_count ?? $class->classMembers()->count();
                    $reportsDone = $class->progress_reports_count ?? $class->progressReports()->count();
                    $remaining = max(0, $studentCount - $reportsDone);

                    $progressPercentage =
                        $studentCount > 0 ? round(($reportsDone / $studentCount) * 100) : 0;
                @endphp

                <article class="progress-class-card">

                    {{-- Header card --}}
                    <div class="progress-class-card-cover {{ $class['color'] }}">
                        <span class="progress-class-level">DEUTSCH</span>
                        <h3>{{ $class['name'] }}</h3>
                        <span class="progress-class-code-large">DE</span>
                    </div>


                    {{-- Body card --}}
                    <div class="progress-class-card-body">

                        <div class="progress-class-title-row">

                            <div>
                                <h3>
                                    {{ $class['name'] }}
                                </h3>

                                <p>
                                    {{ $class['description'] }}
                                </p>
                            </div>

                            <button type="button" class="progress-card-menu">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>

                        </div>


                        {{-- Statistik --}}
                        <div class="progress-class-stats">

                            <div class="progress-stat">

                                <div class="progress-stat-icon">
                                    <i class="bi bi-mortarboard-fill icon-theme-brown"></i>
                                </div>

                                <div>
                                    <strong>
                                        {{ $studentCount }}
                                    </strong>

                                    <span>
                                        Peserta didik
                                    </span>
                                </div>

                            </div>


                            <div class="progress-stat">

                                <div class="progress-stat-icon">
                                    <i class="bi bi-file-earmark-text icon-theme-dark"></i>
                                </div>

                                <div>
                                    <strong>
                                        {{ $reportsDone }}
                                    </strong>

                                    <span>
                                        Report selesai
                                    </span>
                                </div>

                            </div>

                        </div>


                        {{-- Progress report --}}
                        <div class="progress-report-summary">

                            <div class="progress-report-summary-top">

                                <span>
                                    Progress Report
                                </span>

                                <strong>
                                    {{ $reportsDone }}
                                    /
                                    {{ $studentCount }}
                                </strong>

                            </div>

                            <div class="progress-report-bar">
                                <span style="width: {{ $progressPercentage }}%;">
                                </span>
                            </div>

                            <div class="progress-report-summary-bottom">

                                <span>
                                    {{ $progressPercentage }}% selesai
                                </span>

                                @if ($studentCount === 0)
                                    <span style="color: #b45309; font-weight: 600;">
                                        Belum ada siswa
                                    </span>
                                @elseif ($remaining > 0)
                                    <span>
                                        {{ $remaining }} belum dibuat
                                    </span>
                                @else
                                    <span style="color: #15803d; font-weight: 600;">
                                        Semua selesai
                                    </span>
                                @endif

                            </div>

                        </div>


                        {{-- Footer --}}
                        <div class="progress-class-card-footer">

                            <a href="{{ route('guru.progress.class', $class['id']) }}" class="progress-open-button">

                                Lihat Progress

                                <i class="bi bi-arrow-right ms-1"></i>

                            </a>

                        </div>

                    </div>

                </article>
            @empty
                <div class="progress-empty-container" style="grid-column: 1 / -1;">
                    <div class="progress-empty-illustration">
                        <i class="bi bi-building icon-theme-gold"></i>
                    </div>
                    <h3>Belum Ada Kelas yang Diajar</h3>
                    <p>
                        Anda belum memiliki kelas yang diajar. Buat kelas baru untuk mulai menambahkan materi dan memantau progress siswa.
                    </p>
                    <div class="progress-empty-actions">
                        <a href="{{ route('guru.kelas.index') }}" class="progress-primary-action-btn">
                            Kelola Kelas Saya <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            @endforelse

        </div>

    </section>

@endsection
