<?php

namespace App\Http\Controllers;

use App\Models\Acteur;
use Illuminate\Http\Request;

class ActeurController extends Controller
{

    public function show($id)
    {
        $acteur = Acteur::with('films')->findOrFail($id);

        return view('acteurs.show', compact('acteur'));
    }
}
