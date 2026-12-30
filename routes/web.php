<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\CekPendaftaranController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\TentangController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AnggotaController as AdminAnggotaController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Admin\DokumentasiController as AdminDokumentasiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\TentangController as AdminTentangController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');

Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
Route::get('/kegiatan/{id}', [KegiatanController::class, 'show'])->name('kegiatan.show');
Route::get('/kegiatan/{id}/daftar', [KegiatanController::class, 'showDaftar'])->name('kegiatan.daftar');
Route::post('/kegiatan/{id}/daftar', [KegiatanController::class, 'storeDaftar'])->middleware('throttle:10,1')->name('kegiatan.daftar.store');

Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::get('/pendaftaran/{id}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');

Route::get('/cek-pendaftaran', [CekPendaftaranController::class, 'index'])->name('cek-pendaftaran.index');
Route::post('/cek-pendaftaran', [CekPendaftaranController::class, 'cari'])->middleware('throttle:10,1')->name('cek-pendaftaran.cari');

Route::get('/dokumentasi', [DokumentasiController::class, 'index'])->name('dokumentasi.index');

Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::middleware('admin.utama')->group(function () {
            Route::get('/tentang', [AdminTentangController::class, 'edit'])->name('tentang.edit');
            Route::put('/tentang', [AdminTentangController::class, 'update'])->name('tentang.update');

            Route::resource('pengguna', AdminUserController::class)
                ->except(['show'])
                ->parameters(['pengguna' => 'pengguna']);
        });

        Route::resource('anggota', AdminAnggotaController::class)
            ->except(['show'])
            ->parameters(['anggota' => 'anggota']);

        Route::resource('kegiatan', AdminKegiatanController::class)
            ->except(['show'])
            ->parameters(['kegiatan' => 'kegiatan']);

        Route::resource('dokumentasi', AdminDokumentasiController::class)
            ->except(['show'])
            ->parameters(['dokumentasi' => 'dokumentasi']);

        Route::prefix('pendaftaran')->name('pendaftaran.')->group(function () {
            Route::get('/', [AdminPendaftaranController::class, 'index'])->name('index');
            Route::patch('/kehadiran-massal', [AdminPendaftaranController::class, 'updateKehadiranMassal'])->name('kehadiran.massal');
            Route::get('/{pendaftar}', [AdminPendaftaranController::class, 'show'])->name('show');
            Route::patch('/{pendaftar}/kehadiran', [AdminPendaftaranController::class, 'updateKehadiran'])->name('kehadiran');
            Route::delete('/{pendaftar}', [AdminPendaftaranController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/anggota', [LaporanController::class, 'anggota'])->name('anggota');
            Route::get('/kegiatan', [LaporanController::class, 'kegiatan'])->name('kegiatan');
            Route::get('/pendaftar', [LaporanController::class, 'pendaftar'])->name('pendaftar');
            Route::get('/kehadiran', [LaporanController::class, 'kehadiran'])->name('kehadiran');
            Route::get('/partisipasi', [LaporanController::class, 'partisipasi'])->name('partisipasi');
            Route::get('/dokumentasi', [LaporanController::class, 'dokumentasi'])->name('dokumentasi');
            Route::get('/tahunan', [LaporanController::class, 'tahunan'])->name('tahunan');
        });

        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    });
});