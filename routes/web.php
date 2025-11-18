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

Route::get('/films/{id}', [FilmController::class, 'show'])->name('films.show'); //permet de voir le detail d'un film
//{id} pour recup l'id du film dans l'url
//class 'show' dans FilmController.php
