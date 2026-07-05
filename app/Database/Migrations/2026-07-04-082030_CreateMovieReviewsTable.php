<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMovieReviewsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'movie_id' => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'user_id' => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'rating' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
            ],
            'review_text' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('movie_id', 'movies', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        
        // Add unique constraint so one user can only review a movie once
        $this->forge->addUniqueKey(['movie_id', 'user_id']);
        
        $this->forge->createTable('movie_reviews');
    }

    public function down()
    {
        $this->forge->dropTable('movie_reviews');
    }
}
