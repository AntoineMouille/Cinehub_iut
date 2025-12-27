<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Media>
 */
class MediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
 public function definition(): array
{
    return [
        'type' => 'image',
        'url' => 'https://picsum.photos/seed/' . $this->faker->numberBetween(1, 200) . '/640/480',
        'description' => $this->faker->sentence(),
    ];
}
}
