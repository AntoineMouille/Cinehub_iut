<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;
use App\Models\Genre;
use App\Models\Acteur;
use App\Models\Media;
use Carbon\Carbon;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $filmsReel = [
            [
                'titre' => 'Inception',
                'synopsis' => "Dom Cobb est un voleur expérimenté, le meilleur dans l'art dangereux de l'extraction...",
                'img' => 'https://image.tmdb.org/t/p/original/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg',
                'date' => '2010-07-21'
            ],
            [
                'titre' => 'Interstellar',
                'synopsis' => "Le film raconte les aventures d’un groupe d’explorateurs qui utilisent une faille récemment découverte dans l’espace-temps...",
                'img' => 'https://image.tmdb.org/t/p/original/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg',
                'date' => '2014-11-05'
            ],
            [
                'titre' => 'Le Parrain',
                'synopsis' => "En 1945, à New York, les Corleone sont une des 5 familles de la mafia...",
                'img' => 'https://image.tmdb.org/t/p/original/rPdtLWNsZmAtoZl9PK7S2wE3qiS.jpg',
                'date' => '1972-03-14'
            ],
            [
                'titre' => 'Pulp Fiction',
                'synopsis' => "L'odyssée sanglante et burlesque de petits malfrats dans la jungle de Hollywood...",
                'img' => 'https://image.tmdb.org/t/p/original/d5iIlFn5s0ImszYzBPb8JPIfbXD.jpg',
                'date' => '1994-10-14'
            ],
            [
                'titre' => 'The Dark Knight',
                'synopsis' => "Batman aborde la phase ultime de sa guerre contre le crime...",
                'img' => 'https://image.tmdb.org/t/p/original/qJ2tW6WMUDux911r6m7haRef0WH.jpg',
                'date' => '2008-08-13'
            ],
            [
                'titre' => 'Forrest Gump',
                'synopsis' => "Quelques décennies d'histoire américaine, vues à travers les yeux de Forrest Gump...",
                'img' => 'https://image.tmdb.org/t/p/original/arw2vcBveWOVZr6pxd9XTd1TdQa.jpg',
                'date' => '1994-07-06'
            ],
            [
                'titre' => 'Matrix',
                'synopsis' => "Un programmeur informatique découvre que la réalité telle qu'il la perçoit n'est qu'une simulation...",
                'img' => 'https://image.tmdb.org/t/p/original/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg',
                'date' => '1999-03-30'
            ],
            [
                'titre' => 'Le Seigneur des Anneaux',
                'synopsis' => "Le jeune Hobbit Frodon Sacquet hérite d'un anneau qui est l'instrument de pouvoir absolu...",
                'img' => 'https://image.tmdb.org/t/p/original/6oom5QYQ2yQTMJIbnvbkBL9cHo6.jpg',
                'date' => '2001-12-19'
            ]
        ];

        $toutGenres = Genre::all();
        $toutActeurs = Acteur::all();

        if ($toutGenres->isEmpty() || $toutActeurs->isEmpty()) {
            return;
        }

        foreach ($filmsReel as $data) {
            $film = Film::firstOrCreate(
                ['titre' => $data['titre']],
                [
                    'synopsis' => $data['synopsis'],
                    'date_sortie' => Carbon::parse($data['date']),
                    'duree' => rand(90, 180),
                    'note' => fake()->randomFloat(1, 0, 5),
                ]
            );

            if ($film->medias()->count() === 0) {
                Media::create([
                    'url' => $data['img'],
                    'type' => 'image',
                    'description' => 'Affiche de ' . $data['titre'],
                    'film_id' => $film->id,
                ]);
            }
        }
    }
}
