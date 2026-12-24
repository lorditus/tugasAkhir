@extends('layouts.appAdmin')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')

@section('content')
    <section class="page-header">
        <div>
            <span class="section-label">PENGATURAN</span>
            <h2>Pengaturan</h2>
            <p>Kelola profil dan keamanan akun administrator Germ.id.</p>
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
                @if (session('error'))
                    <li>{{ session('error') }}</li>
                @endif
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="settings-card">
        <div class="settings-card-header">
            <div>
                <h3>Profil &amp; Akun</h3>
                <p>Kelola username dan email administrator yang digunakan di Germ.id.</p>
            </div>
        </div>

        <form action="{{ route('admin.pengaturan.update') }}" method="POST">
            @csrf
            <div class="settings-form">
                <div class="settings-form-row">
                    <div class="form-group">
                        <label for="adminUsername">Username</label>
                        <input type="text" id="adminUsername" name="username" value="{{ old('username', $user->username) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="adminEmail">Email</label>
                        <input type="email" id="adminEmail" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="adminRole">Peran Pengguna</label>
                    <input type="text" id="adminRole" value="Administrator Sistem" disabled>
                </div>

                <div class="settings-form-actions">
                    <button type="submit" class="primary-button">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </section>

    <section class="settings-card">
        <div class="settings-card-header">
            <div>
                <h3>Keamanan Akun</h3>
                <p>Perbarui password untuk menjaga keamanan akun administrator.</p>
            </div>
        </div>

        <form action="{{ route('admin.pengaturan.password') }}" method="POST">
            @csrf
            <div class="settings-form">
                <div class="form-group">
                    <label for="adminCurrentPassword">Password Saat Ini</label>
                    <input type="password" id="adminCurrentPassword" name="current_password" autocomplete="current-password" required placeholder="Masukkan password saat ini">
                </div>
                <div class="settings-form-row">
                    <div class="form-group">
                        <label for="adminNewPassword">Password Baru</label>
                        <input type="password" id="adminNewPassword" name="password" minlength="8" autocomplete="new-password" required placeholder="Minimal 8 karakter">
                    </div>
                    <div class="form-group">
                        <label for="adminConfirmPassword">Konfirmasi Password Baru</label>
                        <input type="password" id="adminConfirmPassword" name="password_confirmation" minlength="8" autocomplete="new-password" required placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="settings-form-actions">
                    <button type="submit" class="primary-button">Perbarui Password</button>
                </div>
            </div>
        </form>
    </section>
@endsection
