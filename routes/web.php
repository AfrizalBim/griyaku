<?php

use App\Http\Controllers\AboutController;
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
