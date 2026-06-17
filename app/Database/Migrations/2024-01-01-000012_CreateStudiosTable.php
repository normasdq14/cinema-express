<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStudiosTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'cinema_id'  => ['type' => 'BIGINT', 'unsigned' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => '50'],
            'type'       => ['type' => 'ENUM', 'constraint' => ['Regular', 'Premium', 'IMAX', '4DX'], 'default' => 'Regular'],
            'capacity'   => ['type' => 'INT', 'unsigned' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('cinema_id', 'cinemas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('studios', true);
    }

    public function down()
    {
        $this->forge->dropTable('studios', true);
    }
}
