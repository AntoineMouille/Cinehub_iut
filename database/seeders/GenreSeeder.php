<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Action',
            'Aventure',
            'Animation',
            'Comédie',
            'Crime',
            'Documentaire',
            'Drame',
            'Familial',
            'Fantastique',
            'Histoire',
            'Horreur',
            'Musique',
            'Mystère',
            'Romance',
            'Science-Fiction',
            'Téléfilm',
            'Thriller',
            'Guerre',
            'Western'
        ];

        foreach ($genres as $nomGenre) {
            Genre::firstOrCreate([ // évite les doublons
                'name' => $nomGenre
            ], [
                'description' => "Films de la catégorie : $nomGenre."
            ]);
        }
    }
}
