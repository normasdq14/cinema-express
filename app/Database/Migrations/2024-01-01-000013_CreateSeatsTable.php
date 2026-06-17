<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSeatsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'studio_id'   => ['type' => 'BIGINT', 'unsigned' => true],
            'row_letter'  => ['type' => 'VARCHAR', 'constraint' => '2'],
            'seat_number' => ['type' => 'INT', 'unsigned' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['available', 'maintenance'], 'default' => 'available'],
            'created_at'  => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'  => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at'  => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('studio_id', 'studios', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('seats', true);
    }

    public function down()
    {
        $this->forge->dropTable('seats', true);
    }
}
