<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBookingCodeToFoodOrders extends Migration
{
    public function up()
    {
        $fields = [
            'booking_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'order_number'
            ],
        ];

        $this->forge->addColumn('food_orders', $fields);

        // We can optionally add a foreign key if `booking_code` is unique in `bookings`. 
        // It is unique in `bookings`, so let's add it.
        // But doing it via Forge after creation requires executing a raw query, because Forge addForeignKey on existing table requires recreate in some drivers.
        // Let's just add the index and foreign key via query.
        $this->db->query('ALTER TABLE `food_orders` ADD CONSTRAINT `fk_food_orders_booking_code` FOREIGN KEY (`booking_code`) REFERENCES `bookings`(`booking_code`) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `food_orders` DROP FOREIGN KEY `fk_food_orders_booking_code`');
        $this->forge->dropColumn('food_orders', 'booking_code');
    }
}
