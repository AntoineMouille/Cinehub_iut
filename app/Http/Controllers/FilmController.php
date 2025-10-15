<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class FilmController extends Controller
{

    public function index(Request $request)
    {
        $searchFromInput = $request->input('search');
        $searchFromCookie = $request->cookie('film_search');
        $search = $searchFromInput ?? $searchFromCookie;

        $query = Film::query();
        if ($search) {
            $query->where('titre', 'like', '%' . $search . '%');
        }
        $films = $query->get();

        Cookie::queue('film_search', $search, 60);

        return view('film.index', [
            'films' => $films,
            'search' => $search
        ]);
    }
}
