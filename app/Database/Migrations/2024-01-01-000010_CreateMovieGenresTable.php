<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMovieGenresTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'movie_id'   => ['type' => 'BIGINT', 'unsigned' => true],
            'genre_id'   => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('movie_id', 'movies', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('genre_id', 'genres', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('movie_genres', true);
    }

    public function down()
    {
        $this->forge->dropTable('movie_genres', true);
    }
}
