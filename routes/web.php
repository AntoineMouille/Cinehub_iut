<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Auth\ProfilController;
use App\Http\Controllers\MediaController;


Route::get('/', [FilmController::class, 'index'])->name('layouts.index');
Route::get('/contact', function () { return view('layouts.contact'); });
Route::get('/presentation', function () { return view('layouts.presentation'); });

Route::middleware(['auth'])->group(function () {

    // Gestion du PROFIL (Soi-même)
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::patch('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password.update');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');

    Route::get('/films/{id}', [FilmController::class, 'show'])->name('films.show');
});

Route::middleware(['auth', 'role:gestionnaire,admin'])->group(function () {
    Route::get('/create', [FilmController::class, 'create'])->name('films.create');
    Route::post('/create', [FilmController::class, 'store'])->name('films.store');
    Route::get('/films/{id}/edit', [FilmController::class, 'edit'])->name('films.edit');
    Route::put('/films/{id}', [FilmController::class, 'update'])->name('films.update');
    Route::delete('/films/{id}', [FilmController::class, 'destroy'])->name('films.destroy');
});


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class);
    });

require __DIR__.'/auth.php';

Route::middleware(['auth'])->prefix('medias') ->group(function () {
    Route::post('/upload', [MediaController::class, 'upload'])->name('medias.upload');
    Route::delete('/{id}', [MediaController::class, 'delete'])->name('medias.delete');
});
