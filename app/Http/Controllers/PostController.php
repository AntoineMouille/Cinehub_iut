<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * READ - Afficher tous les films
     */
    public function index()
    {
        $films = Post::latest()->paginate(12);
        return view('film.index', compact('films'));
    }

    /**
     * CREATE - Afficher le formulaire de création
     */
    public function create()
    {
        return view('film.create'); // ← film (sans s)
    }

    /**
     * CREATE - Enregistrer un nouveau film
     */
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
            'media' => 'nullable|url|max:500',
        ], [
            'title.required' => 'Le titre est obligatoire',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères',
            'body.required' => 'La description est obligatoire',
            'body.min' => 'La description doit contenir au moins 10 caractères',
            'media.url' => 'L\'URL de l\'affiche doit être valide',
        ]);

        // Création du film
        Post::create($request->only(['title', 'body', 'media']));

        // Redirection avec message de succès
        return redirect()->route('films.index')
            ->with('success', 'Film créé avec succès ! 🎉');
    }

    /**
     * READ - Afficher un film spécifique
     */
    public function show($id)
    {
        $film = Post::findOrFail($id);
        return view('film.show', compact('film')); // ← film (sans s)
    }

    /**
     * UPDATE - Afficher le formulaire d'édition
     */
    public function edit($id)
    {
        $film = Post::findOrFail($id);
        return view('film.edit', compact('film')); // ← film (sans s)
    }

    /**
     * UPDATE - Mettre à jour un film
     */
    public function update(Request $request, $id)
    {
        // Validation des données
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10',
            'media' => 'nullable|url|max:500',
        ], [
            'title.required' => 'Le titre est obligatoire',
            'body.required' => 'La description est obligatoire',
            'media.url' => 'L\'URL de l\'affiche doit être valide',
        ]);

        // Mise à jour du film
        $film = Post::findOrFail($id);
        $film->update($request->only(['title', 'body', 'media']));

        // Redirection avec message de succès
        return redirect()->route('films.show', $id)
            ->with('success', 'Film mis à jour avec succès ! ✅');
    }

    /**
     * DELETE - Supprimer un film
     */
    public function destroy($id)
    {
        $film = Post::findOrFail($id);
        $film->delete();

        return redirect()->route('films.index')
            ->with('success', 'Film supprimé avec succès ! 🗑️');
    }
}
