<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->unique()->sentence(3),
            'poster' => $this->faker->imageUrl(300, 400, 'movies', true, 'Faker'),
            'intro' => $this->faker->text(100),
            'release_date' => $this->faker->dateTimeBetween('+1 days', '+2 years')->format('Y-m-d'),
            'genre_id' => \App\Models\Genre::factory(),
        ];
    }
}
