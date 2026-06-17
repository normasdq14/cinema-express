<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMembershipLevelsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'             => ['type' => 'VARCHAR', 'constraint' => '50'],
            'min_transactions' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'created_at'       => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'       => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at'       => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('membership_levels', true);
    }

    public function down()
    {
        $this->forge->dropTable('membership_levels', true);
    }
}
