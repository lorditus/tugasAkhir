@extends('layouts.appAdmin')

@section('title', 'Manajemen Kelas - Germ.id Admin')
@section('page-title', 'Manajemen Kelas')

@section('content')

    {{-- HEADER HALAMAN --}}
    <section class="admin-page-header">
        <div class="admin-page-title">
            <span class="section-label">PEMBELAJARAN & RUANG KELAS</span>
            <h2>Manajemen Kelas</h2>
            <p>Kelola seluruh ruang kelas, konfigurasi kurikulum level CEFR, dan atur anggota pengajar serta murid.</p>
        </div>

        <button type="button" class="btn-gold" onclick="openCreateClassModal()">
            <i class="bi bi-plus-lg"></i>
            <span>Buat Kelas Baru</span>
        </button>
    </section>

    {{-- STAT RINGKASAN KELAS --}}
    <div class="admin-stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));">
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fff7d9; color: #0D090B;">
                <i class="bi bi-building"></i>
            </div>
            <div class="admin-stat-info">
                <span>Total Ruang Kelas</span>
                <strong>{{ $totalClasses }}</strong>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fff7d9; color: #D99B00;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="admin-stat-info">
                <span>Kelas Aktif</span>
                <strong>{{ $activeClasses }}</strong>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fef2f2; color: #A62103;">
                <i class="bi bi-person-workspace"></i>
            </div>
            <div class="admin-stat-info">
                <span>Guru Pengajar</span>
                <strong>{{ $allTeachers->count() }}</strong>
            </div>
        </div>
    </div>

    {{-- TABEL KELAS DENGAN FILTER & SEARCH --}}
    <div class="admin-card">

        {{-- TOOLBAR FILTER --}}
        <form method="GET" action="{{ route('admin.kelas.index') }}" class="admin-toolbar">
            <div class="admin-search-box">
                <i class="bi bi-search text-muted"></i>
                <input type="text" name="search" value="{{ $currentSearch }}" placeholder="Cari nama kelas atau kode kelas...">
            </div>

            <div class="admin-filter-group">
                <select name="level" class="admin-select" onchange="this.form.submit()">
                    <option value="">Semua Level CEFR</option>
                    <option value="A1" {{ $currentLevel === 'A1' ? 'selected' : '' }}>A1 (Pemula)</option>
                    <option value="A2" {{ $currentLevel === 'A2' ? 'selected' : '' }}>A2 (Dasar)</option>
                    <option value="B1" {{ $currentLevel === 'B1' ? 'selected' : '' }}>B1 (Menengah)</option>
                    <option value="B2" {{ $currentLevel === 'B2' ? 'selected' : '' }}>B2 (Lanjutan)</option>
                </select>

                <select name="status" class="admin-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="archived" {{ $currentStatus === 'archived' ? 'selected' : '' }}>Arsip</option>
                </select>

                @if ($currentSearch || $currentLevel || $currentStatus)
                    <a href="{{ route('admin.kelas.index') }}" class="btn-white btn-sm">
                        Reset Filter
                    </a>
                @endif
            </div>
        </form>

        {{-- TABEL DAFTAR KELAS --}}
        <div class="admin-table-container table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Ruang Kelas</th>
                        <th>Kode Kelas</th>
                        <th>Level</th>
                        <th>Guru Pengajar</th>
                        <th>Peserta Didik</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classes as $index => $c)
                        @php
                            $rowNum = $classes->firstItem() + $index;
                        @endphp
                        <tr>
                            <td>{{ $rowNum }}</td>
                            <td>
                                <div>
                                    <a href="{{ route('admin.kelas.show', $c->id) }}" style="font-weight: 700; color: var(--admin-black); text-decoration: none; font-size: 14px;">
                                        {{ $c->name }}
                                    </a>
                                    <span style="display: block; font-size: 11.5px; color: var(--admin-gray); margin-top: 2px;">
                                        {{ \Illuminate\Support\Str::limit($c->description ?? 'Tidak ada deskripsi.', 60) }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span style="font-family: monospace; font-weight: 700; background: #faf7f2; border: 1px solid #e2ded8; padding: 3px 8px; border-radius: 6px; color: var(--admin-black); font-size: 12px; letter-spacing: 0.5px;">
                                    {{ $c->class_code }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-level">{{ $c->level }}</span>
                            </td>
                            <td>
                                @if ($c->teachers->isNotEmpty())
                                    <div style="display: flex; flex-direction: column; gap: 3px;">
                                        @foreach ($c->teachers as $t)
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <span style="font-size: 13px; font-weight: 600; color: var(--admin-black);">
                                                    {{ $t->teacherProfile?->full_name ?? $t->username }}
                                                </span>
                                                @if ($t->pivot->is_coordinator)
                                                    <span style="font-size: 9.5px; background: #fef9c3; color: #854d0e; padding: 1px 5px; border-radius: 4px; font-weight: 700; border: 1px solid #fef08a;">Koordinator</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="font-size: 12px; color: #a19d96; font-style: italic;">Belum ada guru</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span style="font-size: 14px; font-weight: 800; color: var(--admin-black);">{{ $c->students_count }}</span>
                                    <span style="font-size: 12px; color: var(--admin-gray);">murid</span>
                                </div>
                            </td>
                            <td>
                                <span class="admin-badge {{ $c->status === 'active' ? 'badge-status-active' : 'badge-status-archived' }}">
                                    <i class="bi {{ $c->status === 'active' ? 'bi-circle-fill' : 'bi-circle' }} me-1" style="font-size: 8px;"></i>
                                    {{ $c->status === 'active' ? 'Aktif' : 'Arsip' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a href="{{ route('admin.kelas.show', $c->id) }}" class="btn-gold btn-sm" style="text-decoration: none;">
                                        <span>Kelola Anggota</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.kelas.destroy', $c->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas {{ addslashes($c->name) }}?')" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-sm" title="Hapus Kelas">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--admin-gray); padding: 36px;">
                                Belum ada kelas yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINASI --}}
        @if ($classes->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid var(--admin-border);">
                {{ $classes->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

    {{-- MODAL BUAT KELAS BARU --}}
    <div id="createClassModal" class="admin-modal-backdrop">
        <div class="admin-modal-dialog">
            <div class="admin-modal-header">
                <h3>Buat Ruang Kelas Baru</h3>
                <button type="button" class="admin-modal-close" onclick="closeCreateClassModal()">×</button>
            </div>

            <form method="POST" action="{{ route('admin.kelas.store') }}">
                @csrf
                <div class="admin-modal-body">
                    <div class="admin-form-group">
                        <label>Nama Kelas</label>
                        <input type="text" name="name" class="admin-form-control" placeholder="Contoh: Bahasa Jerman A1 - Pemula" required>
                    </div>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label>Kode Kelas (Kosongkan untuk otomatis)</label>
                            <input type="text" name="class_code" class="admin-form-control" placeholder="Otomatis digenerate...">
                        </div>

                        <div class="admin-form-group">
                            <label>Level CEFR</label>
                            <select name="level" class="admin-form-control" required>
                                <option value="A1">Level A1 (Anfänger / Pemula)</option>
                                <option value="A2">Level A2 (Grundstufe / Dasar)</option>
                                <option value="B1">Level B1 (Mittelstufe / Menengah)</option>
                                <option value="B2">Level B2 (Fortgeschrittene / Lanjutan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label>Tugaskan Guru Pengajar Awal</label>
                            <select name="teacher_id" class="admin-form-control">
                                <option value="">-- Pilih Guru Pengajar (Opsional) --</option>
                                @foreach ($allTeachers as $t)
                                    <option value="{{ $t->id }}">
                                        {{ $t->teacherProfile?->full_name ?? $t->username }} (@ {{ $t->username }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="admin-form-group">
                            <label>Status Kelas</label>
                            <select name="status" class="admin-form-control" required>
                                <option value="active">Aktif (Dapat diakses)</option>
                                <option value="archived">Arsip</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Deskripsi Kelas</label>
                        <textarea name="description" rows="3" class="admin-form-control" placeholder="Tuliskan tujuan dan gambaran materi kelas ini..."></textarea>
                    </div>
                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn-white" onclick="closeCreateClassModal()">Batal</button>
                    <button type="submit" class="btn-gold">Buat Kelas & Lanjutkan</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function openCreateClassModal() {
            document.getElementById('createClassModal').classList.add('is-open');
        }

        function closeCreateClassModal() {
            document.getElementById('createClassModal').classList.remove('is-open');
        }

        window.addEventListener('click', function(e) {
            const modal = document.getElementById('createClassModal');
            if (e.target === modal) closeCreateClassModal();
        });

        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeCreateClassModal();
        });
    </script>
@endpush
