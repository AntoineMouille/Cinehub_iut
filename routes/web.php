<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Models\Film;

Route::get('/', function () {
    return view('layouts.acceuil');
});

Route::get('/profil', function () {
   return view('layouts.profil');
});

Route::get('/film', [FilmController::class, 'index'])->name('film.index');
