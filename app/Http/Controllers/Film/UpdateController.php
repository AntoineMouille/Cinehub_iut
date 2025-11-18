<?php

namespace App\Http\Controllers\Film;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;


class UpdateController extends Controller
{

    public function edit(Film $film)
    {
        return view('films.edit', compact('film'));
    }


    public function update(Request $request, Film $film)
    {
        // Validation des données
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_date' => 'required|date',
            'duration' => 'required|integer|min:1',
            'genre' => 'required|string|max:100',
            'director' => 'required|string|max:255',
            'poster' => 'nullable|url',
        ]);

        // Mettre à jour le film
        $film->update($validated);

        // Rediriger avec message de succès
        return redirect()
            ->route('films.show', $film)
            ->with('success', 'Film modifié avec succès !');
    }
}
