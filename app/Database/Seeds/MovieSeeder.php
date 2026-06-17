<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run()
    {
        $movies = [
            [
                'title' => 'The Grand Adventure',
                'description' => 'A thrilling journey across the world.',
                'duration' => 120,
                'poster_url' => 'https://via.placeholder.com/300x450.png?text=The+Grand+Adventure',
                'trailer_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'status' => 'now_playing',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'title' => 'Romantic Sunset',
                'description' => 'A beautiful love story.',
                'duration' => 95,
                'poster_url' => 'https://via.placeholder.com/300x450.png?text=Romantic+Sunset',
                'trailer_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'status' => 'now_playing',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'title' => 'Galactic Wars',
                'description' => 'Sci-fi epic space battle.',
                'duration' => 150,
                'poster_url' => 'https://via.placeholder.com/300x450.png?text=Galactic+Wars',
                'trailer_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'status' => 'coming_soon',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'title' => 'Laugh Out Loud',
                'description' => 'Hilarious comedy of the year.',
                'duration' => 105,
                'poster_url' => 'https://via.placeholder.com/300x450.png?text=Laugh+Out+Loud',
                'trailer_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'status' => 'now_playing',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'title' => 'Mystery House',
                'description' => 'A terrifying horror story.',
                'duration' => 110,
                'poster_url' => 'https://via.placeholder.com/300x450.png?text=Mystery+House',
                'trailer_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'status' => 'coming_soon',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('movies')->ignore(true)->insertBatch($movies);
    }
}
