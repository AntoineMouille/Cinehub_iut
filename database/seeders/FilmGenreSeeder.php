<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;
use App\Models\Genre;

class FilmGenreSeeder extends Seeder
{
    public function run(): void
    {
        $films = Film::all();
        $genres = Genre::all();

        if ($films->isEmpty() || $genres->isEmpty()) return;

        foreach ($films as $film) {
            $randomGenres = $genres->random(rand(1, 3))->pluck('id');

            $film->genres()->syncWithoutDetaching($randomGenres);
        }
    }
}
