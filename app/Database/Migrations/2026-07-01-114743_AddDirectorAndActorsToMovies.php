<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDirectorAndActorsToMovies extends Migration
{
    public function up()
    {
        $this->forge->addColumn('movies', [
            'director' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'description'
            ],
            'actors' => [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'director'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('movies', ['director', 'actors']);
    }
}
