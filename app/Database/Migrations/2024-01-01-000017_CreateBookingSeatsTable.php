<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingSeatsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'seat_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'price'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('seat_id', 'seats', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('booking_seats', true);
    }

    public function down()
    {
        $this->forge->dropTable('booking_seats', true);
    }
}
