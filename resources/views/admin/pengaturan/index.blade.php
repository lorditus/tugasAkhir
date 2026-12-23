@extends('layouts.appAdmin')

@section('title', 'Pengaturan Administrator - Germ.id')
@section('page-title', 'Pengaturan Akun')

@section('content')

    <section class="admin-page-header">
        <div class="admin-page-title">
            <span class="section-label">AKUN & KEAMANAN SISTEM</span>
            <h2>Pengaturan Administrator</h2>
            <p>Kelola profil akun, data kredensial, dan perbarui kata sandi akun administrator Germ.id.</p>
        </div>
    </section>

    <div class="row g-4">

        {{-- PROFIL ADMIN --}}
        <div class="col-12 col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h3>
                        <i class="bi bi-person-circle me-2 icon-theme-brown"></i><span>Profil Akun</span>
                    </h3>
                    <p>Perbarui identitas username dan alamat email akun admin.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.pengaturan.update') }}" style="padding: 24px;">
                @csrf
                <div class="admin-form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="admin-form-control" value="{{ old('username', $user->username) }}" required>
                </div>

                <div class="admin-form-group" style="margin-top: 16px;">
                    <label>Email Administrator</label>
                    <input type="email" name="email" class="admin-form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="admin-form-group" style="margin-top: 16px;">
                    <label>Peran Pengguna</label>
                    <input type="text" class="admin-form-control" value="Administrator Sistem (Super Admin)" disabled style="background: #f1ede8; cursor: not-allowed; color: #5a544f;">
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn-gold">
                        <i class="bi bi-floppy"></i>
                        <span>Simpan Profil</span>
                    </button>
                </div>
            </form>
        </div>
        </div>

        {{-- UBAH PASSWORD --}}
        <div class="col-12 col-lg-6">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h3>
                        <i class="bi bi-lock-fill me-2 icon-theme-red"></i><span>Ubah Kata Sandi</span>
                    </h3>
                    <p>Pastikan menggunakan kata sandi yang aman dan sulit ditebak.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.pengaturan.password') }}" style="padding: 24px;">
                @csrf
                <div class="admin-form-group">
                    <label>Password Saat Ini</label>
                    <input type="password" name="current_password" class="admin-form-control" placeholder="Masukkan password saat ini" required>
                </div>

                <div class="admin-form-group" style="margin-top: 16px;">
                    <label>Password Baru</label>
                    <input type="password" name="password" class="admin-form-control" placeholder="Minimal 6 karakter" required>
                </div>

                <div class="admin-form-group" style="margin-top: 16px;">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="admin-form-control" placeholder="Ketik ulang password baru" required>
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn-gold">
                        <i class="bi bi-key-fill"></i>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </div>
            </form>
        </div>
        </div>

    </div>

@endsection
