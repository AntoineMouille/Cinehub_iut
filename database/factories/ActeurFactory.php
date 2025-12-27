<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Acteur>
 */
class ActeurFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->lastName(),
            'date_naissance' => $this->faker->date(),
            'biographie' => $this->faker->paragraph(4),
        ];
    }
}
