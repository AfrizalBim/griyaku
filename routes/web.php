<?php

use App\Http\Controllers\SurveikuController;
use App\Http\Controllers\PropertikuController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPenggunaController;
use App\Http\Controllers\AdminPropertiController;
use App\Http\Controllers\AdminSurveiController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\FavoritController;
use App\Http\Controllers\GaleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalSurveiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PropertiController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/properti', [PropertiController::class, 'index'])->name('properti.index');

Route::get('/galery', [GaleryController::class, 'index'])->name('galery.index');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/properti/{properti}', [PropertiController::class, 'tampilkanDetail'])
    ->whereNumber('properti')
    ->name('properti.detail');

Route::post('/properti/{properti}/survei', [JadwalSurveiController::class, 'simpanJadwal'])
    ->middleware('auth')
    ->name('properti.survei');

Route::post('/properti/{properti}/favorit', [FavoritController::class, 'ubahStatusFavorit'])
    ->middleware('auth')
    ->name('properti.favorit');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'tampilkanFormLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'prosesLogin'])
        ->middleware('throttle:5,1')
        ->name('login.proses');

    Route::get('/register', [RegisterController::class, 'tampilkanFormRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'prosesRegister'])
        ->middleware('throttle:10,1,register')
        ->name('register.proses');
    Route::get('/captcha', [CaptchaController::class, 'tampilkanGambar'])
        ->middleware('throttle:30,1,captcha')
        ->name('captcha');
});

// Tamu diarahkan ke login dulu, lalu dikembalikan ke aksi ini
Route::middleware('auth')->group(function () {
    Route::get('/properti/{properti}/survei', [JadwalSurveiController::class, 'bukaFormJadwal'])->name('properti.survei.form');
    Route::get('/properti/{properti}/tanya', [PropertiController::class, 'tanyaPenjual'])->name('properti.tanya');
    Route::post('/logout', [LoginController::class, 'prosesLogout'])->name('logout');
});

Route::get('/favorit', [FavoritController::class, 'tampilkanDaftarFavorit'])
    ->middleware('auth')
    ->name('favorit.index');

Route::get('/profil', [ProfilController::class, 'tampilkanProfil'])
    ->middleware('auth')
    ->name('profil.index');

Route::put('/profil', [ProfilController::class, 'perbaruiProfil'])
    ->middleware('auth')
    ->name('profil.perbarui');

Route::middleware('auth')->controller(PropertikuController::class)->group(function () {
    Route::get('/jual-properti', 'tampilkanFormTambah')->name('propertiku.tambah');
    Route::get('/propertiku', 'tampilkanDaftar')->name('propertiku.index');
    Route::post('/propertiku', 'simpanProperti')->name('propertiku.simpan');
    Route::get('/propertiku/{properti}/edit', 'tampilkanFormEdit')->name('propertiku.edit');
    Route::put('/propertiku/{properti}', 'perbaruiProperti')->name('propertiku.perbarui');
    Route::patch('/propertiku/{properti}/status', 'ubahStatusJual')->name('propertiku.status');
    Route::delete('/propertiku/{properti}', 'hapusProperti')->name('propertiku.hapus');
});

Route::middleware('auth')->controller(SurveikuController::class)->group(function () {
    Route::get('/surveiku', 'tampilkanDaftar')->name('surveiku.index');
    Route::patch('/surveiku/{jadwalSurvei}/verifikasi', 'verifikasiJadwal')->name('surveiku.verifikasi');
    Route::patch('/surveiku/{jadwalSurvei}/batal', 'batalkanJadwal')->name('surveiku.batal');
});

Route::get('/admin', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

Route::middleware(['auth', 'admin'])->controller(AdminPenggunaController::class)->group(function () {
    Route::get('/admin/pengguna', 'index')->name('admin.pengguna.index');
    Route::post('/admin/pengguna', 'simpanPengguna')->name('admin.pengguna.simpan');
    Route::put('/admin/pengguna/{pengguna}', 'perbaruiPengguna')->name('admin.pengguna.perbarui');
    Route::delete('/admin/pengguna/{pengguna}', 'hapusPengguna')->name('admin.pengguna.hapus');
});

Route::middleware(['auth', 'admin'])->controller(AdminPropertiController::class)->group(function () {
    Route::get('/admin/properti', 'index')->name('admin.properti.index');
    Route::patch('/admin/properti/{properti}/verifikasi', 'verifikasiProperti')->name('admin.properti.verifikasi');
    Route::delete('/admin/properti/{properti}', 'hapusProperti')->name('admin.properti.hapus');
});

Route::middleware(['auth', 'admin'])->controller(AdminSurveiController::class)->group(function () {
    Route::get('/admin/survei', 'index')->name('admin.survei.index');
    Route::patch('/admin/survei/{jadwalSurvei}/status', 'ubahStatusJadwal')->name('admin.survei.status');
    Route::delete('/admin/survei/{jadwalSurvei}', 'hapusJadwal')->name('admin.survei.hapus');
});
