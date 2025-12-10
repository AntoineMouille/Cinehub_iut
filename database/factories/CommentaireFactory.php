<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commentaire>
 */
class CommentaireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'content' => $this->faker->paragraph(4),
            'note' => $this->faker->randomFloat(1, 0, 5),
            'statut' => $this->faker->randomElement(['validé', 'en_attente', 'supprimé']),
        ];
    }
}
