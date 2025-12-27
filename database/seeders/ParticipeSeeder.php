<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;
use App\Models\Acteur;
use App\Models\Participe;

class ParticipeSeeder extends Seeder
{
    public function run(): void
    {
        $films = Film::all();
        $acteurs = Acteur::all();

        if ($films->isEmpty() || $acteurs->isEmpty()) return;

        foreach ($films as $film) { //Prend un film
            $casting = $acteurs->random(rand(3, 6)); //Pioche plusieurs acteurs

            foreach ($casting as $acteur) { //Prend acteur 1 par 1
                $donneePivot = Participe::factory()->make()->toArray(); // Lui prend un role et une note

                $film->acteurs()->syncWithoutDetaching([ //ajouter sans supprimer
                    $acteur->id => [
                        'role' => $donneePivot['role'],
                        'note' => $donneePivot['note'],
                    ]

                ]);
            }
        }
    }
}
