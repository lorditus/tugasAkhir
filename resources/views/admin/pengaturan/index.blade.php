@extends('layouts.appAdmin')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')

@section('content')
    <section class="page-header">
        <div>
            <span class="section-label">PENGATURAN</span>
            <h2>Pengaturan</h2>
            <p>Kelola profil, username, dan keamanan akun Germ.id.</p>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error') || $errors->any())
        <div class="alert alert-danger rounded-3 mb-4" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @if (session('error')) <li>{{ session('error') }}</li> @endif
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <section class="settings-card">
        <div class="settings-card-header">
            <div>
                <h3>Profil &amp; Akun</h3>
                <p>Kelola informasi profil dan username yang digunakan dalam Germ.id.</p>
            </div>
        </div>

        <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="profile-section">
                <div class="profile-photo-section">
                    <div class="profile-photo" id="adminProfilePhotoPreview" style="{{ $profile?->photo ? "background-image: url('" . asset('storage/' . $profile->photo) . "');" : '' }}">
                        @unless($profile?->photo){{ $user->initials ?: 'AD' }}@endunless
                    </div>
                    <div class="profile-photo-info">
                        <strong>Foto Profil</strong>
                        <span>Gunakan foto yang jelas dan mudah dikenali (JPG/PNG maks. 2MB).</span>
                        <input type="file" id="adminProfilePhotoInput" name="photo" accept="image/*" hidden>
                        <button type="button" class="secondary-button" id="adminChangePhotoButton">Ubah Foto</button>
                    </div>
                </div>

                <div class="settings-form">
                    <div class="settings-form-row">
                        <div class="form-group">
                            <label for="adminFullName">Nama Lengkap</label>
                            <input type="text" id="adminFullName" name="full_name" value="{{ old('full_name', $profile?->full_name ?? '') }}" required maxlength="150" placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="form-group">
                            <label for="adminUsername">Username</label>
                            <input type="text" id="adminUsername" name="username" value="{{ old('username', $user->username) }}" required maxlength="50" placeholder="Masukkan username">
                        </div>
                    </div>

                    <div class="settings-form-row">
                        <div class="form-group">
                            <label for="adminEmail">Email</label>
                            <input type="email" id="adminEmail" name="email" value="{{ old('email', $user->email) }}" required maxlength="150" placeholder="Masukkan alamat email">
                        </div>
                        <div class="form-group">
                            <label for="adminPhone">Nomor Telepon</label>
                            <input type="tel" id="adminPhone" name="phone" value="{{ old('phone', $profile?->phone) }}" maxlength="30" pattern="[+]?[0-9][0-9 ().-]*" title="Gunakan angka dan format umum seperti +, spasi, tanda kurung, titik, atau strip." placeholder="Contoh: 08123456789">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="adminBio">Bio</label>
                        <textarea id="adminBio" name="bio" rows="4" placeholder="Tuliskan informasi singkat tentang diri Anda...">{{ old('bio', $profile?->bio) }}</textarea>
                    </div>

                    <div class="settings-form-actions">
                        <button type="submit" class="primary-button">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </section>

    <section class="settings-card">
        <div class="settings-card-header">
            <div>
                <h3>Keamanan Akun</h3>
                <p>Kelola informasi keamanan dan password akun Anda.</p>
            </div>
        </div>

        <div class="settings-security-list">
            <div class="security-item">
                <div class="security-item-info"><strong>Username</strong><span>Username unik yang digunakan untuk identitas akun Anda di Germ.id.</span></div>
                <div class="security-item-value" style="font-weight: 600;">{{ '@' . ($user->username ?? '-') }}</div>
            </div>
            <div class="security-item">
                <div class="security-item-info"><strong>Email Akun</strong><span>Email yang digunakan untuk masuk ke Germ.id.</span></div>
                <div class="security-item-value">{{ $user->email }}</div>
            </div>
            <div class="security-item">
                <div class="security-item-info"><strong>Password</strong><span>Ubah password secara berkala untuk menjaga keamanan akun.</span></div>
                <button type="button" class="secondary-button" id="adminChangePasswordButton">Ubah Password</button>
            </div>
        </div>
    </section>

    <div class="password-modal" id="adminPasswordModal">
        <div class="password-modal-overlay" id="adminPasswordModalOverlay"></div>
        <div class="password-modal-content">
            <div class="password-modal-header">
                <div><span class="section-label">KEAMANAN AKUN</span><h3>Ubah Password</h3><p>Perbarui password akun Anda untuk menjaga keamanan akun.</p></div>
                <button type="button" class="password-modal-close" id="adminClosePasswordModal" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('admin.pengaturan.password') }}" method="POST">
                @csrf
                <div class="password-form">
                    <div class="form-group"><label for="adminCurrentPassword">Password Saat Ini</label><div class="password-input-wrapper"><input type="password" id="adminCurrentPassword" name="current_password" autocomplete="current-password" required placeholder="Masukkan password saat ini"><button type="button" class="password-toggle" data-target="adminCurrentPassword">Lihat</button></div></div>
                    <div class="form-group"><label for="adminNewPassword">Password Baru</label><div class="password-input-wrapper"><input type="password" id="adminNewPassword" name="password" minlength="8" autocomplete="new-password" required placeholder="Minimal 8 karakter"><button type="button" class="password-toggle" data-target="adminNewPassword">Lihat</button></div></div>
                    <div class="form-group"><label for="adminConfirmPassword">Konfirmasi Password Baru</label><div class="password-input-wrapper"><input type="password" id="adminConfirmPassword" name="password_confirmation" minlength="8" autocomplete="new-password" required placeholder="Masukkan kembali password baru"><button type="button" class="password-toggle" data-target="adminConfirmPassword">Lihat</button></div></div>
                    <div class="password-modal-actions"><button type="button" class="secondary-button" id="adminCancelPasswordButton">Batal</button><button type="submit" class="primary-button">Simpan Password</button></div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const adminChangePhotoButton = document.getElementById('adminChangePhotoButton');
        const adminProfilePhotoInput = document.getElementById('adminProfilePhotoInput');
        const adminProfilePhotoPreview = document.getElementById('adminProfilePhotoPreview');

        adminChangePhotoButton?.addEventListener('click', () => adminProfilePhotoInput?.click());
        adminProfilePhotoInput?.addEventListener('change', function () {
            const file = this.files?.[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                alert('File yang dipilih harus berupa gambar.');
                this.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = event => {
                adminProfilePhotoPreview.textContent = '';
                adminProfilePhotoPreview.style.backgroundImage = `url('${event.target.result}')`;
            };
            reader.readAsDataURL(file);
        });

        const adminPasswordModal = document.getElementById('adminPasswordModal');
        const closeAdminPasswordModal = () => {
            adminPasswordModal?.classList.remove('active');
            ['adminCurrentPassword', 'adminNewPassword', 'adminConfirmPassword'].forEach(id => {
                const input = document.getElementById(id);
                if (input) input.value = '';
            });
        };
        document.getElementById('adminChangePasswordButton')?.addEventListener('click', () => adminPasswordModal?.classList.add('active'));
        document.getElementById('adminClosePasswordModal')?.addEventListener('click', closeAdminPasswordModal);
        document.getElementById('adminCancelPasswordButton')?.addEventListener('click', closeAdminPasswordModal);
        document.getElementById('adminPasswordModalOverlay')?.addEventListener('click', closeAdminPasswordModal);
        document.querySelectorAll('#adminPasswordModal .password-toggle').forEach(button => {
            button.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                if (!input) return;
                input.type = input.type === 'password' ? 'text' : 'password';
                this.textContent = input.type === 'password' ? 'Lihat' : 'Sembunyikan';
            });
        });
        @if($errors->has('current_password') || $errors->has('password'))
            adminPasswordModal?.classList.add('active');
        @endif
    </script>
@endpush
