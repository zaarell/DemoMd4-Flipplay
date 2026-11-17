<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Media;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        Media::updateOrCreate(
            ['title' => 'Interstellar'],
            [
                'genre' => 'Sci-Fi',
                'type' => 'Film',
                'year' => 2014,
                'duration' => 169,
                'quality' => '1080p',
            ]
        );

        Media::updateOrCreate(
            ['title' => 'Parasite'],
            [
                'genre' => 'Thriller',
                'type' => 'Film',
                'year' => 2019,
                'duration' => 132,
                'quality' => '720p',
            ]
        );

        Media::updateOrCreate(
            ['title' => 'Solo Leveling'],
            [
                'genre' => 'Fantasy',
                'type' => 'Novel',
                'author' => 'Chugong',
                'pages' => 200,
            ]
        );

        Media::updateOrCreate(
            ['title' => 'The Beginning After The End'],
            [
                'genre' => 'Fantasy',
                'type' => 'Novel',
                'author' => 'TurtleMe',
                'pages' => 180,
            ]
        );
    }
}
