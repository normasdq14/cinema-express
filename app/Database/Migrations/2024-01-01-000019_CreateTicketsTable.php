<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'seat_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'ticket_number' => ['type' => 'VARCHAR', 'constraint' => '50', 'unique' => true],
            'qr_code_path'  => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['unused', 'used', 'cancelled'], 'default' => 'unused'],
            'created_at'    => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'    => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at'    => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('seat_id', 'seats', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tickets', true);
    }

    public function down()
    {
        $this->forge->dropTable('tickets', true);
    }
}
