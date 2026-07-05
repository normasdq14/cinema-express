<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTransactionUuid extends Migration
{
    public function up()
    {
        $fields = [
            'transaction_uuid' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'id', // or wherever appropriate
            ]
        ];

        // Ensure we handle cases where tables might not exist, but they should in this app.
        $this->forge->addColumn('bookings', $fields);
        $this->forge->addColumn('food_orders', $fields);

        // We could also add an index for faster lookups
        $this->db->query('ALTER TABLE `bookings` ADD INDEX `idx_bookings_txn_uuid` (`transaction_uuid`)');
        $this->db->query('ALTER TABLE `food_orders` ADD INDEX `idx_food_orders_txn_uuid` (`transaction_uuid`)');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `bookings` DROP INDEX `idx_bookings_txn_uuid`');
        $this->db->query('ALTER TABLE `food_orders` DROP INDEX `idx_food_orders_txn_uuid`');
        
        $this->forge->dropColumn('bookings', 'transaction_uuid');
        $this->forge->dropColumn('food_orders', 'transaction_uuid');
    }
}
