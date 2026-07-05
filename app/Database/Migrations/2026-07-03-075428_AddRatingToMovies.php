<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRatingToMovies extends Migration
{
    public function up()
    {
        $this->forge->addColumn('movies', [
            'rating' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'trailer_url',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('movies', 'rating');
    }
}
