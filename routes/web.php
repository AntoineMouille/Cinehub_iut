<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.acceuil');
});

Route::get('/profil', function () {
   return view('layouts.profil');
});
