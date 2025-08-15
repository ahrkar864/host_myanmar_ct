<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Comment;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $movies = Movie::all();

        foreach ($movies as $movie) {
            Comment::factory()->count(rand(2, 5))->create([
                'movie_id' => $movie->id
            ]);
        }
    }
}
