<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id'     => ['type' => 'BIGINT', 'unsigned' => true, 'unique' => true],
            'transaction_id' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => true, 'unique' => true],
            'payment_type'   => ['type' => 'VARCHAR', 'constraint' => '50', 'null' => true],
            'amount'         => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'status'         => ['type' => 'ENUM', 'constraint' => ['pending', 'settlement', 'expired', 'failed', 'cancel'], 'default' => 'pending'],
            'created_at'     => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'     => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at'     => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments', true);
    }

    public function down()
    {
        $this->forge->dropTable('payments', true);
    }
}
