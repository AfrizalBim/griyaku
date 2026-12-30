<?php

use App\Http\Controllers\FavoritController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/properti', [PropertiController::class, 'index'])->name('properti.index');

Route::post('/properti/{properti}/favorit', [FavoritController::class, 'ubahStatusFavorit'])
    ->middleware('auth')
    ->name('properti.favorit');
