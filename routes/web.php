<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\KelasController as GuruKelas;
use App\Http\Controllers\Guru\LatihanController as GuruLatihan;
use App\Http\Controllers\Guru\TugasController as GuruTugas;
use App\Http\Controllers\Guru\BankSoalController as GuruBankSoal;
use App\Http\Controllers\Guru\ProgressController as GuruProgress;
use App\Http\Controllers\Guru\PengaturanController as GuruPengaturan;
use App\Http\Controllers\Guru\VocabularyController as GuruVocabulary;
use App\Http\Controllers\Guru\KalenderController as GuruKalender;
use App\Http\Controllers\Murid\DashboardController as MuridDashboard;
use App\Http\Controllers\Murid\KelasController as MuridKelas;
use App\Http\Controllers\Murid\MateriController as MuridMateri;
use App\Http\Controllers\Murid\LatihanController as MuridLatihan;
use App\Http\Controllers\Murid\TugasController as MuridTugas;
use App\Http\Controllers\Murid\ProgressController as MuridProgress;
use App\Http\Controllers\Murid\PengaturanController as MuridPengaturan;
use App\Http\Controllers\Murid\VocabularyController as MuridVocabulary;
use App\Http\Controllers\Murid\KalenderController as MuridKalender;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\KelasController as AdminKelas;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturan;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Manajemen Pengguna
        Route::get('/users', [AdminUser::class, 'index'])->name('users.index');
        Route::get('/users/template', [AdminUser::class, 'downloadTemplate'])->name('users.template');
        Route::post('/users/import', [AdminUser::class, 'importExcel'])->name('users.import');
        Route::post('/users', [AdminUser::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [AdminUser::class, 'update'])->whereNumber('id')->name('users.update');
        Route::post('/users/{id}/toggle-status', [AdminUser::class, 'toggleStatus'])->whereNumber('id')->name('users.toggleStatus');
        Route::delete('/users/{id}', [AdminUser::class, 'destroy'])->whereNumber('id')->name('users.destroy');

        // Manajemen Kelas & Anggota
        Route::get('/kelas', [AdminKelas::class, 'index'])->name('kelas.index');
        Route::post('/kelas', [AdminKelas::class, 'store'])->name('kelas.store');
        Route::get('/kelas/{id}', [AdminKelas::class, 'show'])->whereNumber('id')->name('kelas.show');
        Route::get('/kelas/{classId}/murid/{studentId}/rapor', [GuruProgress::class, 'showReport'])
            ->whereNumber(['classId', 'studentId'])
            ->name('kelas.students.report');
        Route::put('/kelas/{id}', [AdminKelas::class, 'update'])->whereNumber('id')->name('kelas.update');
        Route::delete('/kelas/{id}', [AdminKelas::class, 'destroy'])->whereNumber('id')->name('kelas.destroy');

        // Anggota Kelas: Guru
        Route::post('/kelas/{id}/teachers', [AdminKelas::class, 'addTeacher'])->whereNumber('id')->name('kelas.teachers.add');
        Route::delete('/kelas/{id}/teachers/{teacherId}', [AdminKelas::class, 'removeTeacher'])->whereNumber(['id', 'teacherId'])->name('kelas.teachers.remove');
        Route::post('/kelas/{id}/teachers/{teacherId}/coordinator', [AdminKelas::class, 'toggleCoordinator'])->whereNumber(['id', 'teacherId'])->name('kelas.teachers.coordinator');

        // Anggota Kelas: Murid
        Route::post('/kelas/{id}/students', [AdminKelas::class, 'addStudent'])->whereNumber('id')->name('kelas.students.add');
        Route::delete('/kelas/{id}/students/{studentId}', [AdminKelas::class, 'removeStudent'])->whereNumber(['id', 'studentId'])->name('kelas.students.remove');
        Route::post('/kelas/{id}/students/{studentId}/status', [AdminKelas::class, 'updateStudentStatus'])->whereNumber(['id', 'studentId'])->name('kelas.students.status');

        // Pengaturan
        Route::get('/pengaturan', [AdminPengaturan::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan', [AdminPengaturan::class, 'update'])->name('pengaturan.update');
        Route::post('/pengaturan/password', [AdminPengaturan::class, 'updatePassword'])->name('pengaturan.password');
    });

/*
|--------------------------------------------------------------------------
| GURU
|--------------------------------------------------------------------------
*/

Route::prefix('guru')
    ->name('guru.')
    ->middleware(['auth', 'role:teacher'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('dashboard');

        // Kelas
        Route::get('/kelas', [GuruKelas::class, 'index'])->name('kelas.index');
        Route::post('/kelas', [GuruKelas::class, 'store'])->name('kelas.simpan');
        Route::post('/kelas/join', [GuruKelas::class, 'join'])->name('kelas.join');
        Route::get('/kelas/{id}', [GuruKelas::class, 'show'])->whereNumber('id')->name('kelas.detail');

        // Pengumuman & Materi (di dalam kelas)
        Route::post('/kelas/{id}/pengumuman', [GuruKelas::class, 'storeAnnouncement'])->whereNumber('id')->name('kelas.pengumuman.simpan');
        Route::post('/kelas/{id}/materi', [GuruKelas::class, 'storeMaterial'])->whereNumber('id')->name('kelas.materi.simpan');
        Route::put('/kelas/{id}/materi/{materiId}', [GuruKelas::class, 'updateMaterial'])->whereNumber(['id', 'materiId'])->name('kelas.materi.update');
        Route::delete('/kelas/{id}/stream/{type}/{itemId}', [GuruKelas::class, 'destroyStreamItem'])->whereNumber(['id', 'itemId'])->name('kelas.stream.destroy');

        // Latihan (exercise / quiz / assessment berbasis soal)
        Route::get('/kelas/{id}/latihan/buat', [GuruLatihan::class, 'create'])->whereNumber('id')->name('kelas.latihan.buat');
        Route::post('/kelas/{id}/latihan', [GuruLatihan::class, 'store'])->whereNumber('id')->name('kelas.latihan.simpan');
        Route::post('/kelas/{id}/latihan/{assessmentId}/pengaturan', [GuruLatihan::class, 'updateSettings'])->whereNumber(['id', 'assessmentId'])->name('kelas.latihan.pengaturan');

        // Tugas (upload berkas)
        Route::post('/kelas/{id}/tugas', [GuruTugas::class, 'store'])->whereNumber('id')->name('kelas.tugas.simpan');
        Route::get('/kelas/{id}/tugas/{tugasId}', [GuruTugas::class, 'show'])->whereNumber(['id', 'tugasId'])->name('kelas.tugas.detail');
        Route::post('/kelas/{id}/tugas/{tugasId}/nilai', [GuruTugas::class, 'grade'])->whereNumber(['id', 'tugasId'])->name('kelas.tugas.nilai');

        // Bank Soal
        Route::get('/soal', [GuruBankSoal::class, 'index'])->name('soal.index');
        Route::get('/soal/buat', [GuruBankSoal::class, 'create'])->name('soal.buat');
        Route::post('/soal', [GuruBankSoal::class, 'store'])->name('soal.simpan');
        Route::get('/soal/{id}', [GuruBankSoal::class, 'show'])->whereNumber('id')->name('soal.detail');
        Route::delete('/soal/{bankId}/question/{questionId}', [GuruBankSoal::class, 'destroyQuestion'])->whereNumber(['bankId', 'questionId'])->name('soal.question.destroy');

        // Progress
        Route::get('/progress', [GuruProgress::class, 'index'])->name('progress.index');
        Route::get('/progress/kelas/{id}', [GuruProgress::class, 'showKelas'])->whereNumber('id')->name('progress.class');
        Route::get('/progress/kelas/{classId}/murid/{studentId}', [GuruProgress::class, 'showReport'])
            ->whereNumber(['classId', 'studentId'])
            ->name('progress.report');
        Route::post('/progress/kelas/{classId}/murid/{studentId}/laporan', [GuruProgress::class, 'storeReport'])
            ->whereNumber(['classId', 'studentId'])
            ->name('progress.report.simpan');

        // Pengaturan
        Route::get('/pengaturan', [GuruPengaturan::class, 'index'])->name('pengaturan');
        Route::post('/pengaturan', [GuruPengaturan::class, 'update'])->name('pengaturan.update');
        Route::post('/pengaturan/password', [GuruPengaturan::class, 'updatePassword'])->name('pengaturan.password');

        // Vocabulary
        Route::get('/vocabulary', [GuruVocabulary::class, 'index'])->name('vocabulary.index');
        Route::post('/vocabulary', [GuruVocabulary::class, 'store'])->name('vocabulary.simpan');
        Route::put('/vocabulary/{id}', [GuruVocabulary::class, 'update'])->whereNumber('id')->name('vocabulary.update');
        Route::delete('/vocabulary/{id}', [GuruVocabulary::class, 'destroy'])->whereNumber('id')->name('vocabulary.hapus');

        // Kalender
        Route::get('/kalender', [GuruKalender::class, 'index'])->name('kalender.index');
    });

/*
|--------------------------------------------------------------------------
| MURID
|--------------------------------------------------------------------------
*/

Route::prefix('murid')
    ->name('murid.')
    ->middleware(['auth', 'role:student'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [MuridDashboard::class, 'index'])->name('dashboard');

        // Kelas
        Route::get('/kelas', [MuridKelas::class, 'index'])->name('kelas.index');
        Route::post('/kelas/join', [MuridKelas::class, 'join'])->name('kelas.join');
        Route::get('/kelas/{id}', [MuridKelas::class, 'show'])->whereNumber('id')->name('kelas.kelasDetail');

        // Materi
        Route::get('/kelas/{id}/materi/{materiId}', [MuridMateri::class, 'show'])
            ->whereNumber(['id', 'materiId'])
            ->name('kelas.materiDetail');
        Route::post('/kelas/{id}/materi/{materiId}/progress', [MuridMateri::class, 'updateProgress'])
            ->whereNumber(['id', 'materiId'])
            ->name('kelas.materi.progress');

        // Latihan / Kuis / Evaluasi
        Route::get('/kelas/{id}/latihan/{latihanId}', [MuridLatihan::class, 'show'])
            ->whereNumber(['id', 'latihanId'])
            ->name('kelas.latihanDetail');
        Route::post('/kelas/{id}/latihan/{latihanId}/submit', [MuridLatihan::class, 'submit'])
            ->whereNumber(['id', 'latihanId'])
            ->name('kelas.latihan.submit');

        // Tugas (upload berkas)
        Route::get('/kelas/{id}/tugas/{tugasId}', [MuridTugas::class, 'show'])
            ->whereNumber(['id', 'tugasId'])
            ->name('kelas.tugasDetail');
        Route::post('/kelas/{id}/tugas/{tugasId}/kumpulkan', [MuridTugas::class, 'submit'])
            ->whereNumber(['id', 'tugasId'])
            ->name('kelas.tugas.kumpulkan');

        // To-do / Latihan & Tugas semua kelas
        Route::get('/latihan-kuis', [MuridLatihan::class, 'index'])->name('latihan.index');

        // Progress
        Route::get('/progress', [MuridProgress::class, 'index'])->name('progress.index');
        Route::get('/progress/kelas/{classId}', [MuridProgress::class, 'showClassReport'])
            ->whereNumber('classId')
            ->name('progress.classReport');

        // Pengaturan
        Route::get('/pengaturan', [MuridPengaturan::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan', [MuridPengaturan::class, 'update'])->name('pengaturan.update');
        Route::post('/pengaturan/password', [MuridPengaturan::class, 'updatePassword'])->name('pengaturan.password');

        // Vocabulary
        Route::get('/vocabulary', [MuridVocabulary::class, 'index'])->name('vocabulary.index');

        // Kalender
        Route::get('/kalender', [MuridKalender::class, 'index'])->name('kalender.index');
    });
