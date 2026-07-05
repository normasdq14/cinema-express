<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFoodOrdersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                      => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'                 => ['type' => 'BIGINT', 'unsigned' => true],
            'booking_id'              => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'order_number'            => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'total_amount'            => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'status'                  => ['type' => 'ENUM', 'constraint' => ['pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled'], 'default' => 'pending'],
            'payment_type'            => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'payment_status'          => ['type' => 'ENUM', 'constraint' => ['pending', 'paid', 'failed', 'expired'], 'default' => 'pending'],
            'midtrans_transaction_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'snap_token'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'notes'                   => ['type' => 'TEXT', 'null' => true],
            'created_at'              => ['type' => 'DATETIME', 'null' => true],
            'updated_at'              => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'              => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('food_orders');
    }

    public function down()
    {
        $this->forge->dropTable('food_orders');
    }
}
