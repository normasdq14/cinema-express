<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVouchersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'code'            => ['type' => 'VARCHAR', 'constraint' => '50', 'unique' => true],
            'type'            => ['type' => 'ENUM', 'constraint' => ['percentage', 'nominal'], 'default' => 'nominal'],
            'discount_value'  => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'max_discount'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'min_purchase'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'usage_limit'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'start_date'      => ['type' => 'DATE'],
            'end_date'        => ['type' => 'DATE'],
            'created_at'      => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'      => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at'      => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('vouchers', true);
    }

    public function down()
    {
        $this->forge->dropTable('vouchers', true);
    }
}
