@extends('layouts.appAdmin')

@section('title', 'Manajemen Anggota — ' . $classroom->name)
@section('page-title', 'Detail Kelas & Anggota')

@section('content')

    {{-- HEADER HALAMAN & IDENTITAS KELAS --}}
    <section class="admin-page-header">
        <div class="admin-page-title">
            <div style="margin-bottom: 8px;">
                <a href="{{ route('admin.kelas.index') }}" class="btn-white btn-sm" style="text-decoration: none;">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Daftar Kelas</span>
                </a>
            </div>
            <span class="section-label">MANAJEMEN RUANG KELAS & ANGGOTA</span>
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 4px;">
                <span class="badge-level" style="font-size: 13px; padding: 4px 10px; background: #fff3d0; color: #854d0e; font-weight: 800; border-radius: 6px; border: 1px solid #fde68a;">
                    CEFR {{ $classroom->level }}
                </span>
                <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--admin-black);">{{ $classroom->name }}</h2>
                <span class="admin-badge {{ $classroom->status === 'active' ? 'badge-status-active' : 'badge-status-archived' }}">
                    <i class="bi {{ $classroom->status === 'active' ? 'bi-circle-fill' : 'bi-circle' }} me-1" style="font-size: 8px;"></i>
                    {{ $classroom->status === 'active' ? 'Kelas Aktif' : 'Arsip' }}
                </span>
            </div>

            <p style="margin: 6px 0 0; font-size: 13.5px; color: var(--admin-gray);">
                Kode Kelas: <strong style="font-family: monospace; color: var(--admin-black); background: #eee8e0; padding: 2px 7px; border-radius: 5px; font-size: 12.5px;">{{ $classroom->class_code }}</strong> ·
                {{ $classroom->description ?: 'Tidak ada deskripsi khusus untuk kelas ini.' }}
            </p>
        </div>

        <div class="admin-header-actions">
            <button type="button" class="btn-white" onclick="openEditClassModal()">
                <i class="bi bi-pencil-square"></i>
                <span>Edit Informasi Kelas</span>
            </button>
        </div>
    </section>

    {{-- STAT RINGKASAN ANGGOTA KELAS --}}
    <div class="admin-stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));">
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fff7d9; color: #591202;">
                <i class="bi bi-person-workspace"></i>
            </div>
            <div class="admin-stat-info">
                <span>Guru Pengajar</span>
                <strong>{{ $classroom->teachers->count() }}</strong>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fef2f2; color: #A62103;">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="admin-stat-info">
                <span>Murid Terdaftar</span>
                <strong>{{ $classroom->students->count() }}</strong>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fff7d9; color: #D99B00;">
                <i class="bi bi-book-fill"></i>
            </div>
            <div class="admin-stat-info">
                <span>Modul Materi</span>
                <strong>{{ $classroom->materials->count() }}</strong>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #f5f0e8; color: #0D090B;">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div class="admin-stat-info">
                <span>Aktivitas / Tugas</span>
                <strong>{{ $classroom->assessments->count() + $classroom->assignments->count() }}</strong>
            </div>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- BAGIAN 1: MANAJEMEN GURU PENGAJAR                     --}}
    {{-- ====================================================== --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h3>
                    <i class="bi bi-person-workspace me-2 icon-theme-brown"></i><span>Guru Pengajar</span>
                    <span style="font-size: 12px; font-weight: 700; background: #fff7d9; color: #591202; padding: 2px 8px; border-radius: 9999px;">
                        {{ $classroom->teachers->count() }}
                    </span>
                </h3>
                <p>Daftar guru yang memiliki hak akses untuk mengajar, membuat materi, dan mengevaluasi murid di kelas ini.</p>
            </div>

            <button type="button" class="btn-gold btn-sm" onclick="openAddTeacherModal()">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Guru ke Kelas</span>
            </button>
        </div>

        <div class="admin-table-container table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Guru Pengajar</th>
                        <th>Peran Dalam Kelas</th>
                        <th>Tanggal Ditugaskan</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classroom->classTeachers as $index => $ct)
                        @php
                            $t = $ct->teacher;
                            $tName = $t?->teacherProfile?->full_name ?? $t?->username ?? 'Guru';
                            $tInitials = collect(explode(' ', $tName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="admin-user-cell">
                                    <div class="admin-avatar avatar-teacher">
                                        {{ $tInitials ?: 'GR' }}
                                    </div>
                                    <div>
                                        <strong>{{ $tName }}</strong>
                                        <span>@ {{ $t?->username }} · {{ $t?->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span class="admin-badge {{ $ct->is_coordinator ? 'badge-role-admin' : 'badge-role-teacher' }}">
                                        @if ($ct->is_coordinator)
                                            <i class="bi bi-star-fill me-1 icon-theme-gold"></i> Koordinator Utama
                                        @else
                                            Pengajar Reguler
                                        @endif
                                    </span>

                                    <form method="POST" action="{{ route('admin.kelas.teachers.coordinator', ['id' => $classroom->id, 'teacherId' => $t->id]) }}" style="margin: 0; display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-white btn-sm" style="padding: 3px 8px; font-size: 11px;" title="Ubah status koordinator">
                                            {{ $ct->is_coordinator ? 'Turunkan ke Reguler' : 'Jadikan Koordinator' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td style="font-size: 12.5px; color: var(--admin-gray);">
                                {{ $ct->joined_at ? \Carbon\Carbon::parse($ct->joined_at)->format('d M Y, H:i') : '-' }}
                            </td>
                            <td style="text-align: right;">
                                <form method="POST" action="{{ route('admin.kelas.teachers.remove', ['id' => $classroom->id, 'teacherId' => $t->id]) }}" onsubmit="return confirm('Keluarkan guru {{ addslashes($tName) }} dari kelas ini?')" style="margin: 0; display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">
                                        <span>Keluarkan Guru</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--admin-gray); padding: 36px 20px;">
                                <i class="bi bi-person-workspace fs-2 d-block mb-2 icon-theme-muted"></i>
                                Belum ada guru yang ditugaskan di kelas ini. Klik tombol <strong>"Tambah Guru ke Kelas"</strong> untuk menugaskan pengajar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- BAGIAN 2: MANAJEMEN MURID TERDAFTAR                    --}}
    {{-- ====================================================== --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h3>
                    <i class="bi bi-mortarboard-fill me-2 icon-theme-red"></i><span>Murid Terdaftar</span>
                    <span style="font-size: 12px; font-weight: 700; background: #fef2f2; color: #A62103; padding: 2px 8px; border-radius: 9999px;">
                        {{ $classroom->students->count() }}
                    </span>
                </h3>
                <p>Peserta didik yang terdaftar dan mengikuti kegiatan belajar mengajar di kelas ini.</p>
            </div>

            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                {{-- Pencarian cepat di tabel murid --}}
                <div class="admin-search-box" style="min-width: 200px; padding: 6px 12px;">
                    <i class="bi bi-search text-muted"></i>
                    <input type="text" id="studentTableSearch" placeholder="Cari nama murid..." oninput="filterStudentTable()">
                </div>

                <button type="button" class="btn-gold btn-sm" onclick="openAddStudentModal()">
                    <i class="bi bi-plus-lg"></i>
                    <span>Daftarkan Murid ke Kelas</span>
                </button>
            </div>
        </div>

        <div class="admin-table-container table-responsive">
            <table class="admin-table" id="studentClassTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Peserta Didik</th>
                        <th>Student ID</th>
                        <th>Status Anggota</th>
                        <th>Tanggal Terdaftar</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classroom->classMembers as $index => $cm)
                        @php
                            $s = $cm->student;
                            $sName = $s?->studentProfile?->full_name ?? $s?->username ?? 'Murid';
                            $sIdFormatted = 'STU-' . str_pad((string)($s?->id ?? 0), 4, '0', STR_PAD_LEFT);
                            $sInitials = collect(explode(' ', $sName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                        @endphp
                        <tr class="student-row">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="admin-user-cell">
                                    <div class="admin-avatar avatar-student">
                                        {{ $sInitials ?: 'ST' }}
                                    </div>
                                    <div>
                                        <strong class="student-search-target">{{ $sName }}</strong>
                                        <span class="student-search-email">@ {{ $s?->username }} · {{ $s?->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="font-family: monospace; font-size: 12px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 3px 8px; border-radius: 6px; color: #475569;">
                                    {{ $sIdFormatted }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.kelas.students.status', ['id' => $classroom->id, 'studentId' => $s->id]) }}" style="margin: 0; display: inline;">
                                    @csrf
                                    <button type="submit" class="admin-badge {{ $cm->status === 'active' ? 'badge-status-active' : 'badge-status-inactive' }}" style="cursor: pointer; border: none; font-family: inherit;" title="Klik untuk ubah status keanggotaan">
                                        <i class="bi {{ $cm->status === 'active' ? 'bi-circle-fill' : 'bi-circle' }} me-1" style="font-size: 8px;"></i>
                                        {{ $cm->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td style="font-size: 12.5px; color: var(--admin-gray);">
                                {{ $cm->joined_at ? \Carbon\Carbon::parse($cm->joined_at)->format('d M Y, H:i') : '-' }}
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    {{-- Tautan Progress Report Murid --}}
                                    <a href="{{ route('admin.kelas.students.report', ['classId' => $classroom->id, 'studentId' => $s->id]) }}" target="_blank" class="btn-white btn-sm" title="Lihat Progress Report Siswa">
                                        <i class="bi bi-bar-chart-line me-1"></i><span>Rapor</span>
                                    </a>

                                    {{-- Tombol Keluarkan Murid --}}
                                    <form method="POST" action="{{ route('admin.kelas.students.remove', ['id' => $classroom->id, 'studentId' => $s->id]) }}" onsubmit="return confirm('Keluarkan murid {{ addslashes($sName) }} dari kelas ini?')" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-sm" title="Keluarkan dari kelas">
                                            <span>Keluarkan</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--admin-gray); padding: 36px 20px;">
                                <i class="bi bi-mortarboard fs-2 d-block mb-2 icon-theme-muted"></i>
                                Belum ada murid yang didaftarkan di kelas ini.<br>
                                Klik tombol <strong>"Daftarkan Murid ke Kelas"</strong> untuk menambahkan peserta didik secara langsung.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- MODAL TAMBAH GURU KE KELAS                             --}}
    {{-- ====================================================== --}}
    <div id="addTeacherModal" class="admin-modal-backdrop">
        <div class="admin-modal-dialog">
            <div class="admin-modal-header">
                <h3>Tambah Guru ke Kelas</h3>
                <button type="button" class="admin-modal-close" onclick="closeAddTeacherModal()">×</button>
            </div>

            <form method="POST" action="{{ route('admin.kelas.teachers.add', $classroom->id) }}">
                @csrf
                <div class="admin-modal-body">
                    @if ($availableTeachers->isNotEmpty())
                        <div class="admin-form-group">
                            <label>Pilih Guru Pengajar</label>
                            <select name="teacher_id" class="admin-form-control" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach ($availableTeachers as $at)
                                    <option value="{{ $at->id }}">
                                        {{ $at->teacherProfile?->full_name ?? $at->username }} (@ {{ $at->username }} · {{ $at->email }})
                                    </option>
                                @endforeach
                            </select>
                            <small style="color: var(--admin-gray); margin-top: 4px; display: block;">Hanya menampilkan guru berstatus aktif yang belum terdaftar di kelas ini.</small>
                        </div>

                        <div class="admin-form-group" style="margin-top: 14px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="is_coordinator" value="1" style="width: 17px; height: 17px; accent-color: var(--admin-gold);">
                                <span style="font-size: 13.5px; font-weight: 600; color: var(--admin-black);">Tandai sebagai Koordinator Utama Kelas</span>
                            </label>
                            <small style="color: var(--admin-gray); margin-left: 25px; display: block;">Koordinator bertanggung jawab memantau keseluruhan aktivitas kelas.</small>
                        </div>
                    @else
                        <div style="background: var(--admin-cream); border: 1px dashed var(--admin-border); border-radius: 12px; padding: 24px; text-align: center;">
                            <i class="bi bi-info-circle fs-3 d-block mb-2 icon-theme-gold"></i>
                            <strong style="color: var(--admin-black);">Semua Guru Sudah Terdaftar</strong>
                            <p style="font-size: 13px; color: var(--admin-gray); margin: 4px 0 0;">Seluruh akun guru aktif dalam sistem saat ini telah ditugaskan ke kelas ini.</p>
                        </div>
                    @endif
                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn-white" onclick="closeAddTeacherModal()">Batal</button>
                    @if ($availableTeachers->isNotEmpty())
                        <button type="submit" class="btn-gold">Tugaskan Guru</button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- MODAL DAFTARKAN MURID KE KELAS                        --}}
    {{-- ====================================================== --}}
    <div id="addStudentModal" class="admin-modal-backdrop">
        <div class="admin-modal-dialog">
            <div class="admin-modal-header">
                <h3>Daftarkan Murid ke Kelas</h3>
                <button type="button" class="admin-modal-close" onclick="closeAddStudentModal()">×</button>
            </div>

            <form method="POST" action="{{ route('admin.kelas.students.add', $classroom->id) }}">
                @csrf
                <div class="admin-modal-body">
                    @if ($availableStudents->isNotEmpty())
                        <div class="admin-form-group">
                            <label>Pilih Murid</label>
                            <select name="student_id" class="admin-form-control" required>
                                <option value="">-- Pilih Murid --</option>
                                @foreach ($availableStudents as $as)
                                    <option value="{{ $as->id }}">
                                        {{ $as->studentProfile?->full_name ?? $as->username }} (@ {{ $as->username }} · {{ $as->email }})
                                    </option>
                                @endforeach
                            </select>
                            <small style="color: var(--admin-gray); margin-top: 4px; display: block;">Pilih murid aktif yang belum terdaftar di kelas ini.</small>
                        </div>

                        <div class="admin-form-group" style="margin-top: 14px;">
                            <label>Status Keanggotaan</label>
                            <select name="status" class="admin-form-control" required>
                                <option value="active">Aktif (Dapat mengakses kelas & materi)</option>
                                <option value="inactive">Nonaktif (Ditangguhkan sementara)</option>
                            </select>
                        </div>
                    @else
                        <div style="background: var(--admin-cream); border: 1px dashed var(--admin-border); border-radius: 12px; padding: 24px; text-align: center;">
                            <i class="bi bi-info-circle fs-3 d-block mb-2 icon-theme-gold"></i>
                            <strong style="color: var(--admin-black);">Semua Murid Sudah Terdaftar</strong>
                            <p style="font-size: 13px; color: var(--admin-gray); margin: 4px 0 0;">Seluruh akun murid aktif telah terdaftar ke dalam kelas ini.</p>
                        </div>
                    @endif
                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn-white" onclick="closeAddStudentModal()">Batal</button>
                    @if ($availableStudents->isNotEmpty())
                        <button type="submit" class="btn-gold">Daftarkan Murid</button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- MODAL EDIT INFORMASI KELAS                             --}}
    {{-- ====================================================== --}}
    <div id="editClassModal" class="admin-modal-backdrop">
        <div class="admin-modal-dialog">
            <div class="admin-modal-header">
                <h3>Edit Informasi Kelas</h3>
                <button type="button" class="admin-modal-close" onclick="closeEditClassModal()">×</button>
            </div>

            <form method="POST" action="{{ route('admin.kelas.update', $classroom->id) }}">
                @csrf
                @method('PUT')
                <div class="admin-modal-body">
                    <div class="admin-form-group">
                        <label>Nama Kelas</label>
                        <input type="text" name="name" class="admin-form-control" value="{{ old('name', $classroom->name) }}" required>
                    </div>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label>Kode Kelas</label>
                            <input type="text" name="class_code" class="admin-form-control" value="{{ old('class_code', $classroom->class_code) }}" required>
                        </div>

                        <div class="admin-form-group">
                            <label>Level CEFR</label>
                            <select name="level" class="admin-form-control" required>
                                <option value="A1" {{ $classroom->level === 'A1' ? 'selected' : '' }}>Level A1 (Anfänger / Pemula)</option>
                                <option value="A2" {{ $classroom->level === 'A2' ? 'selected' : '' }}>Level A2 (Grundstufe / Dasar)</option>
                                <option value="B1" {{ $classroom->level === 'B1' ? 'selected' : '' }}>Level B1 (Mittelstufe / Menengah)</option>
                                <option value="B2" {{ $classroom->level === 'B2' ? 'selected' : '' }}>Level B2 (Fortgeschrittene / Lanjutan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Status Kelas</label>
                        <select name="status" class="admin-form-control" required>
                            <option value="active" {{ $classroom->status === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="archived" {{ $classroom->status === 'archived' ? 'selected' : '' }}>Arsip</option>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label>Deskripsi Kelas</label>
                        <textarea name="description" rows="3" class="admin-form-control">{{ old('description', $classroom->description) }}</textarea>
                    </div>
                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn-white" onclick="closeEditClassModal()">Batal</button>
                    <button type="submit" class="btn-gold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Modal Tambah Guru
        function openAddTeacherModal() {
            document.getElementById('addTeacherModal').classList.add('is-open');
        }
        function closeAddTeacherModal() {
            document.getElementById('addTeacherModal').classList.remove('is-open');
        }

        // Modal Daftarkan Murid
        function openAddStudentModal() {
            document.getElementById('addStudentModal').classList.add('is-open');
        }
        function closeAddStudentModal() {
            document.getElementById('addStudentModal').classList.remove('is-open');
        }

        // Modal Edit Kelas
        function openEditClassModal() {
            document.getElementById('editClassModal').classList.add('is-open');
        }
        function closeEditClassModal() {
            document.getElementById('editClassModal').classList.remove('is-open');
        }

        // Filter realtime tabel murid
        function filterStudentTable() {
            const query = document.getElementById('studentTableSearch').value.toLowerCase();
            const rows = document.querySelectorAll('#studentClassTable .student-row');

            rows.forEach(function(row) {
                const name = row.querySelector('.student-search-target')?.textContent.toLowerCase() || '';
                const email = row.querySelector('.student-search-email')?.textContent.toLowerCase() || '';
                if (name.includes(query) || email.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Tutup modal klik backdrop
        window.addEventListener('click', function(e) {
            ['addTeacherModal', 'addStudentModal', 'editClassModal'].forEach(function(id) {
                const el = document.getElementById(id);
                if (e.target === el) el.classList.remove('is-open');
            });
        });

        // Tutup modal dengan ESC
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                ['addTeacherModal', 'addStudentModal', 'editClassModal'].forEach(function(id) {
                    document.getElementById(id)?.classList.remove('is-open');
                });
            }
        });
    </script>
@endpush
