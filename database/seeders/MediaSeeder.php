<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Media;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $films = Film::all();

        foreach ($films as $film) {
            Media::factory()->create([
                'film_id' => $film->id,
            ]);
        }
    }
}
