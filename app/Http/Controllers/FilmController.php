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
    // edit le film
    public function edit($id)
    {
        $film = Film::findOrFail($id);
        return view('film.edit', compact('film'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'date_sortie' => 'required|date',
            'duree' => 'required|integer|min:1',
            'note' => 'required|numeric|min:0|max:5',
            'media' => 'nullable|url|max:500',
        ]);

        // Mise à jour du film
        $film = Film::findOrFail($id);
        $film->titre = $request->input('titre');
        $film->synopsis = $request->input('synopsis');
        $film->date_sortie = $request->input('date_sortie');
        $film->duree = $request->input('duree');
        $film->note = $request->input('note');
        $film->media = $request->input('media');
        $film->save();

        return redirect()->route('layouts.index')->with('Film mis à jour avec succès.');
    }

    public function create(){
        return view('film.create');
    }

    public function store(Request $request){
        // Validation des données

        $request->validate([
            'titre' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'date_sortie' => 'required|date',
            'duree' => 'required|integer|min:1',
            'note' => 'required|numeric|min:0|max:5',
            'media' => 'nullable|url|max:500',
        ]);

        // Si la validation échoue, Laravel redirige automatiquement l'utilisateur vers le formulaire avec les erreurs.
        // Création du film
        $film = new Film();
        $film->titre = $request->input('titre');
        $film->synopsis = $request->input('synopsis');
        $film->date_sortie = $request->input('date_sortie');
        $film->duree = $request->input('duree');
        $film->note = $request->input('note');
        $film->media = $request->input('media');
        $film->save();



        // Redirection avec un message de succès
        return redirect()->route('layouts.index')->with('success', 'Film créé avec succès.');
    }

    public function destroy($id){
        $film = Film::findOrFail($id);
        $film->delete();
        return redirect()->route('layouts.index')->with('success', 'Film supprimé avec succès.');
    }

}
