<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run()
    {
        $genres = [
            'Action', 'Drama', 'Comedy', 'Horror', 'Romance',
            'Sci-Fi', 'Thriller', 'Animation', 'Documentary', 'Fantasy'
        ];

        $data = [];
        foreach ($genres as $genre) {
            $data[] = [
                'name' => $genre,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
        }

        $this->db->table('genres')->ignore(true)->insertBatch($data);
    }
}
