<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Gate;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        // Sécurité
        Gate::authorize('viewAny', Film::class);

        // Cookies & Recherche
        $search = $request->input('search') ?? $request->cookie('film_search');

        $query = Film::query();
        if ($search) {
            $query->where('titre', 'like', '%' . $search . '%');
            Cookie::queue('film_search', $search, 60);
        } else {
            Cookie::queue(Cookie::forget('film_search'));
        }

        $films = $query->get();

        return view('film.index', compact('films', 'search'));
    }

    public function show($id)
    {
        $film = Film::findOrFail($id);
        Gate::authorize('view', $film);
        return view('film.show', compact('film'));
    }

    public function create()
    {
        Gate::authorize('create', Film::class);
        return view('film.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Film::class);

        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'date_sortie' => 'required|date',
            'duree' => 'required|integer|min:1',
            'note' => 'required|numeric|min:0|max:5',
            'media' => 'nullable|url|max:500',
        ]);

        Film::create($data);

        return redirect()->route('layouts.index')->with('success', 'Film créé avec succès.');
    }

    public function edit($id)
    {
        $film = Film::findOrFail($id);
        Gate::authorize('update', $film);
        return view('film.edit', compact('film'));
    }

    public function update(Request $request, $id)
    {
        $film = Film::findOrFail($id);
        Gate::authorize('update', $film);

        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'date_sortie' => 'required|date',
            'duree' => 'required|integer|min:1',
            'note' => 'required|numeric|min:0|max:5',
            'media' => 'nullable|url|max:500',
        ]);

        $film->update($data);

        return redirect()->route('layouts.index')->with('success', 'Film mis à jour.');
    }

    public function destroy($id)
    {
        $film = Film::findOrFail($id);
        Gate::authorize('delete', $film);
        $film->delete();
        return redirect()->route('layouts.index')->with('success', 'Film supprimé.');
    }
}
