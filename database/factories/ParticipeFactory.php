<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Participe>
 */
class ParticipeFactory extends Factory
{

    public function definition():array
    {
        $rolePossible = ['John Doe', 'L\'inspecteur Harry', 'Le Parrain', 'Le Détective', 'Le Méchant', 'James', 'Arthur', 'Le Capitaine', 'Le Héros', 'Le Voyageur','Le Sauveur'];


        return[
            'role' => $this->faker->randomElement($rolePossible),
            'note' => $this->faker->randomFloat(1, 0, 5),
    ];
    }
}
