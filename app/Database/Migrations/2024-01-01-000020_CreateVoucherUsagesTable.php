<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVoucherUsagesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'voucher_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'user_id'          => ['type' => 'BIGINT', 'unsigned' => true],
            'discount_applied' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'created_at'       => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'       => ['type' => 'TIMESTAMP', 'null' => true],
            'deleted_at'       => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('voucher_id', 'vouchers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('voucher_usages', true);
    }

    public function down()
    {
        $this->forge->dropTable('voucher_usages', true);
    }
}
