<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\TugasController as GuruTugasController;
use App\Http\Controllers\Guru\PengumpulanController;
use App\Http\Controllers\Guru\PenilaianController;
use App\Http\Controllers\Siswa\PengumpulanController as SiswaPengumpulanController;
use App\Http\Controllers\Guru\ProfileController;


use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\TugasController as SiswaTugasController;
use App\Http\Controllers\Siswa\NilaiController;
use App\Http\Controllers\Siswa\ProfilController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Guru\SoalController;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'storeRegister']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Guru
|--------------------------------------------------------------------------
*/

Route::prefix('guru')->group(function () {

    // Dashboard
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])
        ->name('guru.dashboard');

    // CRUD Tugas
    Route::resource('/tugas', GuruTugasController::class);

    // ===========================
    // SOAL ESSAY
    // ===========================

    Route::get('/tugas/{tugas}/soal', [SoalController::class, 'index'])
        ->name('guru.soal.index');

    Route::post('/tugas/{tugas}/soal', [SoalController::class, 'store'])
        ->name('guru.soal.store');

    Route::get('/soal/{soal}/edit', [SoalController::class, 'edit'])
        ->name('guru.soal.edit');

    Route::put('/soal/{soal}', [SoalController::class, 'update'])
        ->name('guru.soal.update');

    Route::delete('/soal/{soal}', [SoalController::class, 'destroy'])
        ->name('guru.soal.destroy');

    Route::get('/tugas/{tugas}/preview', [SoalController::class, 'preview'])
        ->name('guru.soal.preview');

    Route::get('/guru/tugas/{tugas}/qrcode', [GuruTugasController::class, 'qrcode'])
        ->name('guru.tugas.qrcode');

    // ===========================
    // PENGUMPULAN
    // ===========================

    // Semua pengumpulan
    Route::get('/pengumpulan', [PengumpulanController::class, 'semua'])
        ->name('guru.pengumpulan.semua');

    // Pengumpulan berdasarkan tugas
    Route::get('/pengumpulan/{tugas}', [PengumpulanController::class, 'index'])
        ->name('guru.pengumpulan.index');

    // Detail pengumpulan siswa
    Route::get('/pengumpulan/detail/{pengumpulan}', [PengumpulanController::class, 'show'])
        ->name('guru.pengumpulan.show');

    // Simpan nilai
    Route::post('/pengumpulan/nilai/{pengumpulan}', [PengumpulanController::class, 'nilai'])
        ->name('guru.pengumpulan.nilai');

    // ===========================
    // PENILAIAN
    // ===========================

    Route::get('/penilaian', [PenilaianController::class, 'index'])
    ->name('guru.penilaian.index');

    Route::get('/penilaian/{siswa}', [PenilaianController::class, 'show'])
        ->name('guru.penilaian.show');


});

/*
|--------------------------------------------------------------------------
| Siswa
|--------------------------------------------------------------------------
*/

Route::prefix('siswa')->group(function () {

    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])
        ->name('siswa.dashboard');

    Route::get('/tugas', [SiswaTugasController::class, 'index'])
        ->name('siswa.tugas.index');

    Route::get('/tugas/{tugas}', [SiswaTugasController::class, 'show'])
        ->name('siswa.tugas.show');

    Route::post('/tugas/{tugas}/essay', [SiswaTugasController::class, 'submitEssay'])
        ->name('siswa.tugas.essay');

    Route::post('/tugas/{tugas}/upload', [SiswaTugasController::class, 'submitUpload'])
        ->name('siswa.tugas.upload');
    
    Route::get('/pengumpulan', [SiswaPengumpulanController::class, 'index'])
    ->name('siswa.pengumpulan.index');
    
    Route::get('/nilai', [NilaiController::class, 'index'])
        ->name('siswa.nilai.index');
    
    Route::get('/profil', [ProfilController::class, 'index'])
    ->name('siswa.profil');

});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Kelola Siswa
    |--------------------------------------------------------------------------
    */

    Route::get('/siswa', [SiswaController::class, 'index'])
        ->name('admin.siswa');

    Route::get('/siswa/create', [SiswaController::class, 'create'])
        ->name('admin.siswa.create');

    Route::post('/siswa/store', [SiswaController::class, 'store'])
        ->name('admin.siswa.store');

    Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])
        ->name('admin.siswa.edit');

    Route::put('/siswa/{id}', [SiswaController::class, 'update'])
        ->name('admin.siswa.update');

    Route::post('/siswa/{id}/approve', [SiswaController::class, 'approve'])
        ->name('admin.siswa.approve');

    Route::get('/siswa/{id}', [SiswaController::class, 'show'])
        ->name('admin.siswa.show');

    /*
    |--------------------------------------------------------------------------
    | Kelola Guru
    |--------------------------------------------------------------------------
    */

    Route::get('/guru', [GuruController::class, 'index'])
        ->name('admin.guru');

    Route::get('/guru/create', [GuruController::class, 'create'])
        ->name('admin.guru.create');

    Route::post('/guru/store', [GuruController::class, 'store'])
        ->name('admin.guru.store');

    Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])
        ->name('admin.guru.edit');

    Route::put('/guru/{id}', [GuruController::class, 'update'])
        ->name('admin.guru.update');

    Route::delete('/guru/{id}', [GuruController::class, 'destroy'])
        ->name('admin.guru.delete');

});