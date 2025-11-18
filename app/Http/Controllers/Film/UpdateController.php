<?php

namespace App\Http\Controllers\Film;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    /**
     * Affiche le formulaire de modification d'un film
     */
    public function edit($id)
    {
        $film = Film::findOrFail($id);
        return view('film.edit', compact('film'));
    }

    /**
     * Met à jour un film dans la base de données
     */
    public function update(Request $request, $id)
    {
        // Validation des données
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

        // Redirection avec un message de succès
        return redirect()->route('films.index')->with('success', 'Film mis à jour avec succès.');
    }
}
