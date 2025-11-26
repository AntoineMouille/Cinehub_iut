<?php

namespace App\Http\Controllers\Film;

use App\Models\Film;
use Illuminate\Http\Request;

class CreateController
{
    function create(){
        return view('film.create');
    }

    function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            // autres règles de validation pour les autres champs
        ]);
        // Si la validation échoue, Laravel redirige automatiquement l'utilisateur vers le formulaire avec les erreurs.
        // Création du film
        $film = new Film();
        $film->title = $request->input('title');
        // autres champs à remplir
        $film->save();
        // Redirection avec un message de succès
        return redirect()->route('films.index')->with('success', 'Film créé avec succès.');
    }


}

