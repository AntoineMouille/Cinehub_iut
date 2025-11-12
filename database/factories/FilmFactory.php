<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Film>
 */
class FilmFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(3, true),
            'date_sortie' => $this->faker->date(),
            'synopsis' => $this->faker->paragraph(4),
            'media' => 'https://picsum.photos/seed/' . $this->faker->word() . '/640/480', // Pour image rdm qui s'affiche (donné par ia)
            'duree' => $this->faker->numberBetween(60, 300),
            'note' => $this->faker->randomFloat(1, 0, 5),
        ];
    }
}
