<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Auth\ProfilController;

Route::get('/', [FilmController::class, 'index'])->name('layouts.index');
Route::get('/contact', function () { return view('layouts.contact'); });
Route::get('/presentation', function () { return view('layouts.presentation'); });

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware(['auth'])->group(function () {
Route::get('/profil', function () {
    return view('profil.show');
});
Route::get('/edit-profile', function () {
    return view('profil.edit');
});

    Route::get('/films/{id}', [FilmController::class, 'show'])->name('films.show');
});

Route::middleware(['auth', 'role:gestionnaire,admin'])->group(function () {
    Route::get('/create', [FilmController::class, 'create'])->name('films.create');
    Route::post('/create', [FilmController::class, 'store'])->name('films.store');
    Route::get('/films/{id}/edit', [FilmController::class, 'edit'])->name('films.edit');
    Route::put('/films/{id}', [FilmController::class, 'update'])->name('films.update');
    Route::delete('/films/{id}', [FilmController::class, 'destroy'])->name('films.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::patch('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password.update');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
});
