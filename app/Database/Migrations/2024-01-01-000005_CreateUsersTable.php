<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'email'               => ['type' => 'VARCHAR', 'constraint' => '100', 'unique' => true],
            'password'            => ['type' => 'VARCHAR', 'constraint' => '255'],
            'name'                => ['type' => 'VARCHAR', 'constraint' => '100'],
            'phone'               => ['type' => 'VARCHAR', 'constraint' => '20', 'null' => true],
            'membership_level_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'status'              => ['type' => 'ENUM', 'constraint' => ['active', 'banned'], 'default' => 'active'],
            'created_at'          => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'          => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at'          => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('membership_level_id', 'membership_levels', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('users', true);
    }

    public function down()
    {
        $this->forge->dropTable('users', true);
    }
}
