<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentaireController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $filmId)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'note' => 'required|numeric|min:0|max:5',
        ]);

        $film = Film::findOrFail($filmId);

        Commentaire::create([
            'content' => $request->input('content'),
            'note' => $request->input('note'),
            'user_id' => Auth::id(),
            'film_id' => $film->id,
            'statut' => 'en_attente',
        ]);

        return back()->with('success', 'Votre commentaire a été ajouté et est en attente de validation.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Commentaire $commentaire)
    {
        // Vérifier si l'utilisateur est l'auteur
        if (Auth::id() !== $commentaire->user_id) {
            abort(403);
        }

        if ($commentaire->statut === 'validé') {
             return back()->with('error', 'Vous ne pouvez pas modifier un commentaire déjà validé.');
        }

        $request->validate([
            'content' => 'required|string|max:1000',
            'note' => 'required|numeric|min:0|max:5',
        ]);

        $commentaire->update([
            'content' => $request->input('content'),
            'note' => $request->input('note'),
            'statut' => 'en_attente', // Repasse en attente après modif
        ]);

        return back()->with('success', 'Votre commentaire a été mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Commentaire $commentaire)
    {
        $user = Auth::user();

        if ($user->role === 'admin' || $user->role === 'gestionnaire') {
            // Admin/Gestionnaire : passe en statut 'supprimé' (rejeté)
            $commentaire->update(['statut' => 'supprimé']);
            return back()->with('success', 'Le commentaire a été rejeté.');
        }

        if ($user->id === $commentaire->user_id) {
            // L'utilisateur supprime physiquement son commentaire
            if (in_array($commentaire->statut, ['en_attente', 'supprimé'])) {
                $commentaire->delete();
                return back()->with('success', 'Votre commentaire a été définitivement supprimé.');
            } else {
                 return back()->with('error', 'Vous ne pouvez pas supprimer ce commentaire.');
            }
        }

        abort(403);
    }

    public function valider(Commentaire $commentaire)
    {
        if (!in_array(Auth::user()->role, ['admin', 'gestionnaire'])) {
            abort(403);
        }

        $commentaire->update(['statut' => 'validé']);
        return back()->with('success', 'Le commentaire a été validé.');
    }

    public function indexAdmin()
    {
        if (!in_array(Auth::user()->role, ['admin', 'gestionnaire'])) {
            abort(403);
        }

        $commentaires = Commentaire::where('statut', 'en_attente')->with(['user', 'film'])->latest()->get();

        return view('admin.commentaires.index', compact('commentaires'));
    }
}
