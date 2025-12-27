<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use App\Models\Acteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Gate;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Film::class);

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
        $film = Film::with(['genres', 'acteurs'])->findOrFail($id);
        Gate::authorize('view', $film);
        return view('film.show', compact('film'));
    }

    public function create()
    {
        Gate::authorize('create', Film::class);
        $genres = Genre::all();
        $acteurs = Acteur::all();
        return view('film.create', compact('genres', 'acteurs'));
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
            'genres' => 'array',
            'genres.*' => 'exists:genres,id',
            'acteurs' => 'array',
            'acteurs.*.id' => 'nullable|exists:acteurs,id',
            'acteurs.*.role' => 'nullable|string|max:255',
            'acteurs.*.note' => 'nullable|numeric|min:0|max:5',
        ]);

        $film = Film::create(collect($data)->except(['genres', 'acteurs'])->toArray());

        if ($request->has('genres')) {
            $film->genres()->attach($request->input('genres'));
        }

        if ($request->has('acteurs')) {
            $acteursData = [];
            foreach ($request->input('acteurs') as $acteurInput) {
                if (!empty($acteurInput['id'])) {
                    $acteursData[$acteurInput['id']] = [
                        'role' => $acteurInput['role'] ?? null,
                        'note' => $acteurInput['note'] ?? null
                    ];
                }
            }
            $film->acteurs()->sync($acteursData);
        }

        return redirect()->route('layouts.index')->with('success', 'Film créé avec succès.');
    }

    public function edit($id)
    {
        $film = Film::with(['genres', 'acteurs'])->findOrFail($id);
        $genres = Genre::all();
        $acteurs = Acteur::all();
        Gate::authorize('update', $film);
        return view('film.edit', compact('film', 'genres', 'acteurs'));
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
            'genres' => 'array',
            'genres.*' => 'exists:genres,id',
            'acteurs' => 'array',
            'acteurs.*.id' => 'nullable|exists:acteurs,id',
            'acteurs.*.role' => 'nullable|string|max:255',
            'acteurs.*.note' => 'nullable|numeric|min:0|max:5',
        ]);

        $film->update(collect($data)->except(['genres', 'acteurs'])->toArray());

        $film->genres()->sync($request->input('genres', []));

        $acteursData = [];
        if ($request->has('acteurs')) {
            foreach ($request->input('acteurs') as $acteurInput) {
                if (!empty($acteurInput['id'])) {
                    $acteursData[$acteurInput['id']] = [
                        'role' => $acteurInput['role'] ?? null,
                        'note' => $acteurInput['note'] ?? null
                    ];
                }
            }
        }

        $film->acteurs()->sync($acteursData);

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
