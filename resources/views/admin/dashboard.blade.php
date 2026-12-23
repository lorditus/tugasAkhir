@extends('layouts.appAdmin')

@section('title', 'Dashboard Administrator - Germ.id')
@section('page-title', 'Dashboard')

@section('content')

    {{-- WELCOME BANNER KHAS GERM.ID --}}
    <section class="admin-welcome-banner">
        <div class="admin-welcome-text">
            <span class="admin-welcome-badge">WILLKOMMEN · PANEL ADMINISTRATOR</span>
            <h2>Selamat Datang, <span>{{ Auth::user()->username }}</span>!</h2>
            <p>
                Kelola data pengguna, atur penugasan guru pengajar, dan daftarkan peserta didik ke dalam kelas pembelajaran dengan mudah.
            </p>
        </div>

        <div class="admin-welcome-icon" aria-hidden="true">
            <i class="bi bi-shield-check"></i>
        </div>
    </section>

    {{-- STATISTIK UTAMA --}}
    <div class="admin-stat-grid">
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fff7d9; color: #0D090B;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="admin-stat-info">
                <span>Total Pengguna</span>
                <strong>{{ $totalUsers }}</strong>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fff7d9; color: #591202;">
                <i class="bi bi-person-workspace"></i>
            </div>
            <div class="admin-stat-info">
                <span>Guru Pengajar</span>
                <strong>{{ $totalTeachers }}</strong>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fef2f2; color: #A62103;">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="admin-stat-info">
                <span>Murid Terdaftar</span>
                <strong>{{ $totalStudents }}</strong>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #f5f0e8; color: #0D090B;">
                <i class="bi bi-building"></i>
            </div>
            <div class="admin-stat-info">
                <span>Ruang Kelas</span>
                <strong>{{ $totalClasses }}</strong>
            </div>
        </div>
    </div>

    {{-- STATISTIK KEDUA --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div style="background: var(--admin-white); border: 1px solid var(--admin-border); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 11px; color: var(--admin-gray); font-weight: 700; text-transform: uppercase;">Kelas Aktif</span>
                    <strong style="display: block; font-size: 19px; color: var(--admin-black); margin-top: 2px;">{{ $activeClasses }}</strong>
                </div>
                <i class="bi bi-check-circle-fill fs-5 icon-theme-gold"></i>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div style="background: var(--admin-white); border: 1px solid var(--admin-border); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 11px; color: var(--admin-gray); font-weight: 700; text-transform: uppercase;">Materi Pembelajaran</span>
                    <strong style="display: block; font-size: 19px; color: var(--admin-black); margin-top: 2px;">{{ $totalMaterials }}</strong>
                </div>
                <i class="bi bi-book-fill fs-5 icon-theme-brown"></i>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div style="background: var(--admin-white); border: 1px solid var(--admin-border); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 11px; color: var(--admin-gray); font-weight: 700; text-transform: uppercase;">Aktivitas & Tugas</span>
                    <strong style="display: block; font-size: 19px; color: var(--admin-black); margin-top: 2px;">{{ $totalActivities }}</strong>
                </div>
                <i class="bi bi-pencil-square fs-5 icon-theme-red"></i>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div style="background: var(--admin-white); border: 1px solid var(--admin-border); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 11px; color: var(--admin-gray); font-weight: 700; text-transform: uppercase;">Keanggotaan Kelas</span>
                    <strong style="display: block; font-size: 19px; color: var(--admin-black); margin-top: 2px;">{{ $totalEnrollments }}</strong>
                </div>
                <i class="bi bi-person-check-fill fs-5 icon-theme-dark"></i>
            </div>
        </div>
    </div>

    {{-- DUA KOLOM: PENGGUNA TERBARU & KELAS PEMBELAJARAN --}}
    <div class="row g-4">

        {{-- KOLOM KIRI: PENGGUNA TERBARU --}}
        <div class="col-12 col-xl-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h3>Pengguna Terbaru</h3>
                    <p>Akun yang baru saja didaftarkan ke platform.</p>
                </div>
                <a href="{{ route('admin.users.index') }}" style="font-size: 12.5px; font-weight: 700; color: var(--admin-dark-red); text-decoration: none;">
                    Semua Pengguna <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="admin-table-container table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Peran</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentUsers as $u)
                            @php
                                $uName = ($u->role === 'teacher' ? $u->teacherProfile?->full_name : $u->studentProfile?->full_name) ?: $u->username;
                                $uInitials = collect(explode(' ', $uName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                            @endphp
                            <tr>
                                <td>
                                    <div class="admin-user-cell">
                                        <div class="admin-user-avatar">
                                            {{ $uInitials ?: 'US' }}
                                        </div>
                                        <div>
                                            <strong>{{ $uName }}</strong>
                                            <span>{{ $u->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-badge badge-role-{{ $u->role }}">
                                        @if ($u->role === 'teacher')
                                            <i class="bi bi-person-workspace me-1"></i> Guru
                                        @elseif ($u->role === 'student')
                                            <i class="bi bi-mortarboard me-1"></i> Murid
                                        @else
                                            <i class="bi bi-shield-check me-1"></i> Admin
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <span class="admin-badge badge-status-{{ $u->status }}">
                                        <i class="bi {{ $u->status === 'active' ? 'bi-circle-fill' : 'bi-circle' }} me-1" style="font-size: 8px;"></i>
                                        {{ $u->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td style="font-size: 12px; color: var(--admin-gray);">
                                    {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--admin-gray); padding: 24px;">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        </div>

        {{-- KOLOM KANAN: KELAS PEMBELAJARAN --}}
        <div class="col-12 col-xl-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h3>Kelas Pembelajaran</h3>
                    <p>Ruang kelas aktif yang terdaftar di Germ.id.</p>
                </div>
                <a href="{{ route('admin.kelas.index') }}" style="font-size: 12.5px; font-weight: 700; color: var(--admin-dark-red); text-decoration: none;">
                    Semua Kelas <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="admin-table-container table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Level</th>
                            <th>Pengajar</th>
                            <th>Peserta</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentClasses as $c)
                            @php
                                $mainTeacher = $c->teachers->first();
                                $tName = $mainTeacher ? ($mainTeacher->teacherProfile?->full_name ?? $mainTeacher->username) : 'Belum Ditentukan';
                            @endphp
                            <tr>
                                <td>
                                    <strong style="color: var(--admin-black); display: block;">{{ $c->name }}</strong>
                                    <span style="font-size: 11px; color: var(--admin-gray); font-family: monospace;">{{ $c->class_code }}</span>
                                </td>
                                <td>
                                    <span class="badge-level">{{ $c->level }}</span>
                                </td>
                                <td>
                                    <span style="font-size: 12.5px; color: #333;">{{ $tName }}</span>
                                </td>
                                <td>
                                    <span style="font-weight: 700; color: var(--admin-black);">{{ $c->students_count }}</span>
                                    <span style="font-size: 11.5px; color: var(--admin-gray);">murid</span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.kelas.show', $c->id) }}" class="btn-white btn-sm" style="text-decoration: none;">
                                        Atur Anggota <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--admin-gray); padding: 24px;">
                                    Belum ada ruang kelas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        </div>

    </div>

@endsection
