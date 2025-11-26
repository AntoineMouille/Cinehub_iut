<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Models\Film;
use App\Http\Controllers\PostController;

Route::get('/contact', function () {
    return view('layouts.contact');
});

Route::get('/profil', function () {
    return view('layouts.profil');
});

Route::get('/', [FilmController::class, 'index'])->name('layouts.index');

Route::get('/presentation', function () {
    return view('layouts.presentation');
});

// Route pour voir le détail d'un film
Route::get('/films/{id}', [FilmController::class, 'show'])->name('films.show');

Route::get('/films/{id}/edit', [FilmController::class, 'edit'])->name('films.edit');

// Route pour enregistrer la modification
Route::put('/films/{id}', [FilmController::class, 'update'])->name('films.update');

Route::get('/create', [FilmController::class, 'create'])->name('films.create');
Route::post('/create', [FilmController::class, 'store'])->name('films.store');

Route::delete('/films/{id}', [FilmController::class, 'destroy'])->name('films.destroy');
