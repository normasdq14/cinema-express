<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'schedule_id'  => ['type' => 'BIGINT', 'unsigned' => true],
            'booking_code' => ['type' => 'VARCHAR', 'constraint' => '50', 'unique' => true],
            'total_amount' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'status'       => ['type' => 'ENUM', 'constraint' => ['pending', 'paid', 'cancelled', 'expired'], 'default' => 'pending'],
            'created_at'   => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'   => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at'   => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('schedule_id', 'schedules', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bookings', true);
    }

    public function down()
    {
        $this->forge->dropTable('bookings', true);
    }
}
