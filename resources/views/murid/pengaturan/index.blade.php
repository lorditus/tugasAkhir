@extends('layouts.appMurid')

@section('title', 'Pengaturan')

@section('page-title', 'Pengaturan')

@section('content')

    {{-- ==========================================
         HEADER
    =========================================== --}}

    <section class="page-header">
        <div>
            <span class="section-label">PENGATURAN</span>
            <h2>Pengaturan</h2>
            <p>Kelola profil, username, keamanan akun, dan notifikasi Germ.id.</p>
        </div>
    </section>

    {{-- Notifikasi Sukses / Error --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div style="background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; border-radius: 10px; padding: 14px 18px; margin-bottom: 20px; font-size: 14px;">
            <div style="font-weight: 600; margin-bottom: 6px;">Terjadi kesalahan:</div>
            <ul style="margin: 0; padding-left: 20px;">
                @if(session('error'))
                    <li>{{ session('error') }}</li>
                @endif
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ==========================================
         PROFIL
    =========================================== --}}

    <section class="settings-card">

        <div class="settings-card-header">
            <div>
                <h3>Profil & Akun</h3>
                <p>Kelola informasi profil dan username yang digunakan dalam Germ.id.</p>
            </div>
        </div>

        <form action="{{ route('murid.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="profile-section">

                {{-- FOTO PROFIL --}}
                <div class="profile-photo-section">
                    <div class="profile-photo" id="profilePhotoPreview" style="{{ !empty($profile?->photo) ? "background-image: url('" . asset('storage/' . $profile->photo) . "'); background-size: cover; background-position: center;" : "" }}">
                        @if(empty($profile?->photo))
                            {{ $user->initials ?: 'MR' }}
                        @endif
                    </div>

                    <div class="profile-photo-info">
                        <strong>Foto Profil</strong>
                        <span>Gunakan foto yang jelas dan mudah dikenali (JPG/PNG maks. 2MB).</span>

                        <input type="file" id="profilePhotoInput" name="photo" accept="image/*" hidden>

                        <button type="button" class="secondary-button" id="changePhotoButton">
                            Ubah Foto
                        </button>
                    </div>
                </div>

                {{-- DATA PROFIL --}}
                <div class="settings-form">

                    {{-- NAMA & USERNAME --}}
                    <div class="form-row">
                        <div class="form-group">
                            <label for="profileName">Nama Lengkap</label>
                            <input type="text" id="profileName" name="full_name" value="{{ old('full_name', $profile?->full_name ?? '') }}" required placeholder="Masukkan nama lengkap">
                        </div>

                        <div class="form-group">
                            <label for="profileUsername">Username</label>
                            <input type="text" id="profileUsername" name="username" value="{{ old('username', $user->username) }}" required placeholder="Contoh: johndoe">
                        </div>
                    </div>

                    {{-- EMAIL & NOMOR TELEPON --}}
                    <div class="form-row">
                        <div class="form-group">
                            <label for="profileEmail">Email</label>
                            <input type="email" id="profileEmail" name="email" value="{{ old('email', $user->email) }}" required placeholder="Masukkan alamat email">
                        </div>

                        <div class="form-group">
                            <label for="profilePhone">Nomor Telepon</label>
                            <input type="tel" id="profilePhone" name="phone" value="{{ old('phone', $profile?->phone) }}" placeholder="Contoh: 08123456789" maxlength="30" pattern="[+]?[0-9][0-9 ().-]*" title="Gunakan angka dan format umum seperti +, spasi, tanda kurung, titik, atau strip.">
                        </div>
                    </div>

                    {{-- BIO --}}
                    <div class="form-group">
                        <label for="profileBio">Bio</label>
                        <textarea id="profileBio" name="bio" rows="4" placeholder="Tuliskan informasi singkat tentang diri Anda...">{{ old('bio', $profile?->bio) }}</textarea>
                    </div>

                    {{-- SIMPAN --}}
                    <div class="settings-form-actions">
                        <button type="submit" class="primary-button" id="saveProfileButton">
                            Simpan Perubahan
                        </button>
                    </div>

                </div>

            </div>

        </form>

    </section>


    @include('partials.ttsSettings')

    {{-- ==========================================
         KEAMANAN AKUN
    =========================================== --}}

    <section class="settings-card">

        <div class="settings-card-header">
            <div>
                <h3>Keamanan Akun</h3>
                <p>Kelola informasi keamanan dan password akun Anda.</p>
            </div>
        </div>

        <div class="settings-security-list">

            {{-- USERNAME AKUN --}}
            <div class="security-item">
                <div class="security-item-info">
                    <strong>Username</strong>
                    <span>Username unik yang digunakan untuk identitas akun Anda di Germ.id.</span>
                </div>

                <div class="security-item-value" style="font-weight: 600;">
                    {{ '@' . ($user->username ?? '-') }}
                </div>
            </div>

            {{-- EMAIL AKUN --}}
            <div class="security-item">
                <div class="security-item-info">
                    <strong>Email Akun</strong>
                    <span>Email yang digunakan untuk masuk ke Germ.id.</span>
                </div>

                <div class="security-item-value">
                    {{ $user->email }}
                </div>
            </div>

            {{-- PASSWORD --}}
            <div class="security-item">
                <div class="security-item-info">
                    <strong>Password</strong>
                    <span>Ubah password secara berkala untuk menjaga keamanan akun.</span>
                </div>

                <button type="button" class="secondary-button" id="changePasswordButton">
                    Ubah Password
                </button>
            </div>

        </div>

    </section>

    {{-- Modal Ubah Password --}}
    <div class="password-modal" id="passwordModal">
        <div class="password-modal-overlay" id="passwordModalOverlay"></div>

        <div class="password-modal-content">
            <div class="password-modal-header">
                <div>
                    <span class="section-label">KEAMANAN AKUN</span>
                    <h3>Ubah Password</h3>
                    <p>Perbarui password akun Anda untuk menjaga keamanan akun.</p>
                </div>

                <button type="button" class="password-modal-close" id="closePasswordModal">
                    &times;
                </button>
            </div>

            <form action="{{ route('murid.pengaturan.password') }}" method="POST">
                @csrf

                <div class="password-form">

                    <div class="form-group">
                        <label for="currentPassword">Password Saat Ini</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="currentPassword" name="current_password" required placeholder="Masukkan password saat ini">
                            <button type="button" class="password-toggle" data-target="currentPassword">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="newPassword">Password Baru</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="newPassword" name="password" required minlength="8" placeholder="Minimal 8 karakter">
                            <button type="button" class="password-toggle" data-target="newPassword">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Konfirmasi Password Baru</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="confirmPassword" name="password_confirmation" required minlength="8" placeholder="Masukkan kembali password baru">
                            <button type="button" class="password-toggle" data-target="confirmPassword">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="password-modal-actions">
                        <button type="button" class="secondary-button" id="cancelPasswordButton">
                            Batal
                        </button>

                        <button type="submit" class="primary-button" id="savePasswordButton">
                            Simpan Password
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>


@endsection


@push('scripts')
    <script>
        /*
        |--------------------------------------------------------------------------
        | UBAH FOTO PROFIL
        |--------------------------------------------------------------------------
        */
        const changePhotoButton = document.getElementById('changePhotoButton');
        const profilePhotoInput = document.getElementById('profilePhotoInput');
        const profilePhotoPreview = document.getElementById('profilePhotoPreview');

        if (changePhotoButton && profilePhotoInput) {
            changePhotoButton.addEventListener('click', function() {
                profilePhotoInput.click();
            });

            profilePhotoInput.addEventListener('change', function() {
                const file = this.files[0];
                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('File yang dipilih harus berupa gambar.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(event) {
                    profilePhotoPreview.innerHTML = '';
                    profilePhotoPreview.style.backgroundImage = `url('${event.target.result}')`;
                    profilePhotoPreview.style.backgroundSize = 'cover';
                    profilePhotoPreview.style.backgroundPosition = 'center';
                };
                reader.readAsDataURL(file);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | MODAL UBAH PASSWORD
        |--------------------------------------------------------------------------
        */
        const changePasswordButton = document.getElementById('changePasswordButton');
        const passwordModal = document.getElementById('passwordModal');
        const passwordModalOverlay = document.getElementById('passwordModalOverlay');
        const closePasswordModal = document.getElementById('closePasswordModal');
        const cancelPasswordButton = document.getElementById('cancelPasswordButton');

        function openPasswordModal() {
            if (passwordModal) passwordModal.classList.add('active');
        }

        function closePasswordModalFunction() {
            if (passwordModal) {
                passwordModal.classList.remove('active');
                const curr = document.getElementById('currentPassword');
                const np = document.getElementById('newPassword');
                const cp = document.getElementById('confirmPassword');
                if (curr) curr.value = '';
                if (np) np.value = '';
                if (cp) cp.value = '';
            }
        }

        if (changePasswordButton) {
            changePasswordButton.addEventListener('click', openPasswordModal);
        }
        if (closePasswordModal) {
            closePasswordModal.addEventListener('click', closePasswordModalFunction);
        }
        if (cancelPasswordButton) {
            cancelPasswordButton.addEventListener('click', closePasswordModalFunction);
        }
        if (passwordModalOverlay) {
            passwordModalOverlay.addEventListener('click', closePasswordModalFunction);
        }

        const passwordToggleButtons = document.querySelectorAll('.password-toggle');
        passwordToggleButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const targetId = this.dataset.target;
                const input = document.getElementById(targetId);
                if (!input) return;

                if (input.type === 'password') {
                    input.type = 'text';
                    this.textContent = 'Sembunyikan';
                } else {
                    input.type = 'password';
                    this.textContent = 'Lihat';
                }
            });
        });

        @if($errors->has('current_password') || $errors->has('password'))
            openPasswordModal();
        @endif
    </script>
@endpush
