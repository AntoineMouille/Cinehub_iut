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
        $search = $request->has('search') ? $searchFromInput : $searchFromCookie;

        $query = Film::query();
        if ($search) {
            $query->where('titre', 'like', '%' . $search . '%');
        }
        $films = $query->get();

        // Stocker dans le cookie seulement si search n'est pas vide
        // Ou supprimer le cookie si la recherche est vide
        if ($search) {
            Cookie::queue('film_search', $search, 60);
        } else {
            Cookie::queue(Cookie::forget('film_search'));
        }

        return view('film.index', [
            'films' => $films,
            'search' => $search
        ]);
    }

    public function show($id) {
        $film = Film::findOrFail($id); // Trouver le film par son ID ou échouer
        return view('film.show', compact('film')); // Retourner la vue avec le film
        //compact film permet de passer la variable $film à la vue
    }

}
