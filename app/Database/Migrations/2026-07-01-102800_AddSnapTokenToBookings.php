<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSnapTokenToBookings extends Migration
{
    public function up()
    {
        $this->forge->addColumn('bookings', [
            'midtrans_transaction_id' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'status'
            ],
            'snap_token' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'midtrans_transaction_id'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('bookings', 'snap_token');
        $this->forge->dropColumn('bookings', 'midtrans_transaction_id');
    }
}
