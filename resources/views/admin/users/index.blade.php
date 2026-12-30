@extends('layouts.appAdmin')

@section('title', 'Manajemen Pengguna - Germ.id Admin')
@section('page-title', 'Manajemen Pengguna')

@section('content')

    {{-- HEADER HALAMAN --}}
    <section class="admin-page-header">
        <div class="admin-page-title">
            <span class="section-label">PENGGUNA & HAK AKSES</span>
            <h2>Manajemen Pengguna</h2>
            <p>Kelola data seluruh akun guru, murid, dan administrator platform Germ.id.</p>
        </div>

        <div class="admin-header-actions">
            {{-- Tombol Import Excel --}}
            <button type="button" class="btn-white" onclick="openImportModal()">
                <i class="bi bi-file-earmark-arrow-up"></i>
                <span>Import Excel / CSV</span>
            </button>

            {{-- Tombol Tambah Pengguna Manual --}}
            <button type="button" class="btn-gold" onclick="openCreateUserModal()">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Pengguna</span>
            </button>
        </div>
    </section>

    {{-- STAT RINGKASAN PENGGUNA --}}
    <div class="admin-stat-grid">
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fff7d9; color: #0D090B;"><i class="bi bi-people-fill"></i></div>
            <div class="admin-stat-info">
                <span>Total Pengguna</span>
                <strong>{{ $countAll }}</strong>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fff7d9; color: #591202;"><i class="bi bi-person-workspace"></i></div>
            <div class="admin-stat-info">
                <span>Guru Pengajar</span>
                <strong>{{ $countTeachers }}</strong>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #fef2f2; color: #A62103;"><i class="bi bi-mortarboard-fill"></i></div>
            <div class="admin-stat-info">
                <span>Murid Terdaftar</span>
                <strong>{{ $countStudents }}</strong>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon-wrap" style="background: #f5f0e8; color: #0D090B;"><i class="bi bi-shield-check"></i></div>
            <div class="admin-stat-info">
                <span>Administrator</span>
                <strong>{{ $countAdmins }}</strong>
            </div>
        </div>
    </div>

    {{-- TABEL PENGGUNA DENGAN FILTER & SEARCH --}}
    <div class="admin-card">

        {{-- TOOLBAR FILTER --}}
        <form method="GET" action="{{ route('admin.users.index') }}" class="admin-toolbar">
            <div class="admin-search-box">
                <i class="bi bi-search text-muted"></i>
                <input type="text" name="search" value="{{ $currentSearch }}" placeholder="Cari nama, username, atau email...">
            </div>

            <div class="admin-filter-group">
                <select name="role" class="admin-select" onchange="this.form.submit()">
                    <option value="">Semua Peran</option>
                    <option value="teacher" {{ $currentRole === 'teacher' ? 'selected' : '' }}>Guru (Teacher)</option>
                    <option value="student" {{ $currentRole === 'student' ? 'selected' : '' }}>Murid (Student)</option>
                    <option value="admin" {{ $currentRole === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>

                <select name="status" class="admin-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                @if ($currentSearch || $currentRole || $currentStatus)
                    <a href="{{ route('admin.users.index') }}" class="btn-white btn-sm">
                        Reset Filter
                    </a>
                @endif
            </div>
        </form>

        {{-- TABEL DAFTAR PENGGUNA --}}
        <div class="admin-table-container table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Pengguna</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Keanggotaan Kelas</th>
                        <th>Tanggal Terdaftar</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $u)
                        @php
                            $fullName = ($u->role === 'teacher' ? $u->teacherProfile?->full_name : $u->studentProfile?->full_name) ?: $u->username;
                            $phone = ($u->role === 'teacher' ? $u->teacherProfile?->phone : $u->studentProfile?->phone) ?? '';
                            $bio = ($u->role === 'teacher' ? $u->teacherProfile?->bio : $u->studentProfile?->bio) ?? '';
                            $initials = collect(explode(' ', $fullName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                            $rowNum = $users->firstItem() + $index;
                        @endphp
                        <tr>
                            <td>{{ $rowNum }}</td>
                            <td>
                                <div class="admin-user-cell">
                                    <div class="admin-user-avatar">
                                        {{ $initials ?: 'US' }}
                                    </div>
                                    <div>
                                        <strong>{{ $fullName }}</strong>
                                        <span>@ {{ $u->username }} · {{ $u->email }}</span>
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
                                <form method="POST" action="{{ route('admin.users.toggleStatus', $u->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="admin-badge badge-status-{{ $u->status }}" style="cursor: pointer; border: none; font-family: inherit;" title="Klik untuk ubah status">
                                        <i class="bi {{ $u->status === 'active' ? 'bi-circle-fill' : 'bi-circle' }} me-1" style="font-size: 8px;"></i>
                                        {{ $u->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                @if ($u->role === 'teacher')
                                    <span style="font-size: 13px; color: #333;">{{ $u->taught_classrooms_count }} kelas diajar</span>
                                @elseif ($u->role === 'student')
                                    <span style="font-size: 13px; color: #333;">{{ $u->enrolled_classrooms_count }} kelas diikuti</span>
                                @else
                                    <span style="font-size: 13px; color: var(--admin-gray);">Pengelola Sistem</span>
                                @endif
                            </td>
                            <td style="font-size: 12px; color: var(--admin-gray);">
                                {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    {{-- Tombol Edit --}}
                                    <button type="button" class="btn-white btn-sm"
                                        onclick="openEditUserModal({
                                            id: {{ $u->id }},
                                            username: '{{ addslashes($u->username) }}',
                                            email: '{{ addslashes($u->email) }}',
                                            role: '{{ $u->role }}',
                                            status: '{{ $u->status }}',
                                            full_name: '{{ addslashes($fullName) }}',
                                            phone: '{{ addslashes($phone) }}',
                                            bio: '{{ addslashes($bio) }}'
                                        })">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </button>

                                    {{-- Tombol Hapus (Kecuali diri sendiri atau admin utama) --}}
                                    @if ($u->id !== Auth::id() && $u->id !== 1)
                                        <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ addslashes($u->username) }}?')" style="margin: 0; display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger btn-sm" title="Hapus Pengguna">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--admin-gray); padding: 36px;">
                                Tidak ada data pengguna yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINASI --}}
        @if ($users->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid var(--admin-border);">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

    {{-- ====================================================== --}}
    {{-- MODAL IMPORT PENGGUNA VIA EXCEL / CSV                  --}}
    {{-- ====================================================== --}}
    <div id="importUserModal" class="admin-modal-backdrop">
        <div class="admin-modal-dialog" style="max-width: 600px;">
            <div class="admin-modal-header">
                <h3>Import Pengguna dari Excel / CSV</h3>
                <button type="button" class="admin-modal-close" onclick="closeImportModal()">×</button>
            </div>

            <form method="POST" action="{{ route('admin.users.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="admin-modal-body">

                    {{-- Panduan Template --}}
                    <div style="background: #fffdf5; border: 1px solid #f2e29f; border-radius: 12px; padding: 16px 18px; margin-bottom: 20px;">
                        <strong style="color: #854d0e; font-size: 13.5px; display: block; margin-bottom: 6px;">
                            <i class="bi bi-clipboard-check me-1"></i> Format Berkas Import
                        </strong>
                        <p style="font-size: 12.5px; color: #71550c; line-height: 1.6; margin: 0 0 12px;">
                            Pastikan berkas Excel atau CSV Anda memiliki judul kolom di baris pertama:
                            <code style="background: #fef08a; padding: 2px 6px; border-radius: 4px; font-weight: 700; color: #1a1617;">username, email, password, role, full_name, phone, bio, status</code>
                        </p>

                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="{{ route('admin.users.template', ['format' => 'xlsx']) }}" class="btn-white btn-sm" style="text-decoration: none; border-color: #f2e29f; background: #fff;">
                                <i class="bi bi-file-earmark-excel icon-theme-brown"></i>
                                <span>Download Template Excel (.xlsx)</span>
                            </a>
                            <a href="{{ route('admin.users.template', ['format' => 'csv']) }}" class="btn-white btn-sm" style="text-decoration: none; border-color: #f2e29f; background: #fff;">
                                <i class="bi bi-file-earmark-text icon-theme-dark"></i>
                                <span>Download Template CSV (.csv)</span>
                            </a>
                        </div>
                    </div>

                    {{-- Input Berkas --}}
                    <div class="admin-form-group">
                        <label>Pilih Berkas Excel / CSV</label>
                        <label for="excelFileInput" class="admin-dropzone">
                            <span class="admin-dropzone-icon"><i class="bi bi-folder2-open"></i></span>
                            <span class="admin-dropzone-title" id="dropzoneLabel">Klik untuk memilih berkas (.xlsx, .xls, .csv)</span>
                            <span class="admin-dropzone-sub">Ukuran maksimal berkas 10 MB</span>
                            <input type="file" id="excelFileInput" name="file" accept=".xlsx,.xls,.csv,.txt" required style="display: none;" onchange="updateFileName(this)">
                        </label>
                    </div>

                    {{-- Catatan Pengisian --}}
                    <div style="font-size: 12px; color: var(--admin-gray); line-height: 1.6; margin-top: 14px;">
                        <strong>Catatan:</strong>
                        <ul style="margin: 4px 0 0; padding-left: 18px;">
                            <li>Nilai pada kolom <strong>role</strong> dapat diisi: <code>teacher</code> (atau <em>guru</em>), <code>student</code> (atau <em>murid</em>), atau <code>admin</code>.</li>
                            <li>Jika kolom <strong>password</strong> dikosongkan, default password adalah <code>germid123</code>.</li>
                            <li>Baris dengan username atau email yang sudah ada di database akan dilewati secara otomatis.</li>
                        </ul>
                    </div>

                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn-white" onclick="closeImportModal()">Batal</button>
                    <button type="submit" class="btn-gold">
                        <i class="bi bi-upload"></i>
                        <span>Mulai Import Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- MODAL TAMBAH PENGGUNA MANUAL                           --}}
    {{-- ====================================================== --}}
    <div id="createUserModal" class="admin-modal-backdrop">
        <div class="admin-modal-dialog">
            <div class="admin-modal-header">
                <h3>Tambah Pengguna Baru</h3>
                <button type="button" class="admin-modal-close" onclick="closeCreateUserModal()">×</button>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="admin-modal-body">
                    <div class="admin-form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="full_name" class="admin-form-control" placeholder="Contoh: Johannes Müller" required>
                    </div>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="admin-form-control" placeholder="johannes_m" required>
                        </div>

                        <div class="admin-form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="admin-form-control" placeholder="johannes@germ.id" required>
                        </div>
                    </div>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label>Password Akun</label>
                            <input type="password" name="password" class="admin-form-control" placeholder="Minimal 6 karakter" required>
                        </div>

                        <div class="admin-form-group">
                            <label>Peran (Role)</label>
                            <select name="role" class="admin-form-control" required>
                                <option value="student">Murid (Student)</option>
                                <option value="teacher">Guru (Teacher)</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label>Nomor Telepon / WhatsApp</label>
                            <input type="tel" name="phone" class="admin-form-control" placeholder="+62 812..." maxlength="30" pattern="[+]?[0-9][0-9 ().-]*" title="Gunakan angka dan format umum seperti +, spasi, tanda kurung, titik, atau strip.">
                        </div>

                        <div class="admin-form-group">
                            <label>Status Akun</label>
                            <select name="status" class="admin-form-control" required>
                                <option value="active">Aktif (Bisa Login)</option>
                                <option value="inactive">Nonaktif (Ditangguhkan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Catatan / Bio Singkat (Opsional)</label>
                        <textarea name="bio" rows="2" class="admin-form-control" placeholder="Catatan informasi pengguna..."></textarea>
                    </div>
                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn-white" onclick="closeCreateUserModal()">Batal</button>
                    <button type="submit" class="btn-gold">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- MODAL EDIT PENGGUNA                                    --}}
    {{-- ====================================================== --}}
    <div id="editUserModal" class="admin-modal-backdrop">
        <div class="admin-modal-dialog">
            <div class="admin-modal-header">
                <h3>Edit Data Pengguna</h3>
                <button type="button" class="admin-modal-close" onclick="closeEditUserModal()">×</button>
            </div>

            <form id="editUserForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="admin-modal-body">
                    <div class="admin-form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" id="edit_full_name" name="full_name" class="admin-form-control" required>
                    </div>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label>Username</label>
                            <input type="text" id="edit_username" name="username" class="admin-form-control" required>
                        </div>

                        <div class="admin-form-group">
                            <label>Email</label>
                            <input type="email" id="edit_email" name="email" class="admin-form-control" required>
                        </div>
                    </div>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label>Password Baru (Kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="admin-form-control" placeholder="Biarkan kosong untuk tetap">
                        </div>

                        <div class="admin-form-group">
                            <label>Peran (Role)</label>
                            <select id="edit_role" name="role" class="admin-form-control" required>
                                <option value="student">Murid (Student)</option>
                                <option value="teacher">Guru (Teacher)</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-grid">
                        <div class="admin-form-group">
                            <label>Nomor Telepon / WhatsApp</label>
                            <input type="tel" id="edit_phone" name="phone" class="admin-form-control" maxlength="30" pattern="[+]?[0-9][0-9 ().-]*" title="Gunakan angka dan format umum seperti +, spasi, tanda kurung, titik, atau strip.">
                        </div>

                        <div class="admin-form-group">
                            <label>Status Akun</label>
                            <select id="edit_status" name="status" class="admin-form-control" required>
                                <option value="active">Aktif (Bisa Login)</option>
                                <option value="inactive">Nonaktif (Ditangguhkan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Catatan / Bio Singkat (Opsional)</label>
                        <textarea id="edit_bio" name="bio" rows="2" class="admin-form-control"></textarea>
                    </div>
                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn-white" onclick="closeEditUserModal()">Batal</button>
                    <button type="submit" class="btn-gold">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Modal Import
        function openImportModal() {
            document.getElementById('importUserModal').classList.add('is-open');
        }
        function closeImportModal() {
            document.getElementById('importUserModal').classList.remove('is-open');
        }
        function updateFileName(input) {
            const label = document.getElementById('dropzoneLabel');
            if (input.files && input.files.length > 0) {
                label.innerHTML = '<i class="bi bi-file-earmark-check me-1"></i><strong>' + input.files[0].name + '</strong> (' + (input.files[0].size / 1024).toFixed(1) + ' KB)';
            }
        }

        // Modal Create User
        function openCreateUserModal() {
            document.getElementById('createUserModal').classList.add('is-open');
        }
        function closeCreateUserModal() {
            document.getElementById('createUserModal').classList.remove('is-open');
        }

        // Modal Edit User
        function openEditUserModal(user) {
            const form = document.getElementById('editUserForm');
            form.action = "{{ url('admin/users') }}/" + user.id;

            document.getElementById('edit_full_name').value = user.full_name || '';
            document.getElementById('edit_username').value = user.username || '';
            document.getElementById('edit_email').value = user.email || '';
            document.getElementById('edit_role').value = user.role || 'student';
            document.getElementById('edit_status').value = user.status || 'active';
            document.getElementById('edit_phone').value = user.phone || '';
            document.getElementById('edit_bio').value = user.bio || '';

            document.getElementById('editUserModal').classList.add('is-open');
        }
        function closeEditUserModal() {
            document.getElementById('editUserModal').classList.remove('is-open');
        }

        // Tutup modal klik backdrop
        window.addEventListener('click', function(e) {
            ['createUserModal', 'editUserModal', 'importUserModal'].forEach(function(id) {
                const el = document.getElementById(id);
                if (e.target === el) el.classList.remove('is-open');
            });
        });

        // Tutup dengan ESC
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                ['createUserModal', 'editUserModal', 'importUserModal'].forEach(function(id) {
                    document.getElementById(id)?.classList.remove('is-open');
                });
            }
        });
    </script>
@endpush
