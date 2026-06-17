<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMoviesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'title'       => ['type' => 'VARCHAR', 'constraint' => '200'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'duration'    => ['type' => 'INT'],
            'poster_url'  => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'trailer_url' => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['now_playing', 'coming_soon', 'archived'], 'default' => 'coming_soon'],
            'created_at'  => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'  => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at'  => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('movies', true);
    }

    public function down()
    {
        $this->forge->dropTable('movies', true);
    }
}
