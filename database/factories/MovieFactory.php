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
    public function definition()
    {
        return [
            'title'       => $this->faker->sentence(3),
            'summary'     => $this->faker->paragraph(),
            'cover_image' => 'movies/movie_default.jpg', // use default image
            'genres'      => $this->faker->word(),
            'author'      => $this->faker->name(),
            'tags'        => implode(',', $this->faker->words(3)),
            'imdb_rating' => $this->faker->randomFloat(1, 1, 10),
            'pdf_link'    => $this->faker->url()
        ];
    }
}
