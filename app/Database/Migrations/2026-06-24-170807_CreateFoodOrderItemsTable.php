<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFoodOrderItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'food_order_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'food_item_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'quantity'      => ['type' => 'INT', 'constraint' => 11],
            'price'         => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'subtotal'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('food_order_id', 'food_orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('food_item_id', 'food_items', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('food_order_items');
    }

    public function down()
    {
        $this->forge->dropTable('food_order_items');
    }
}
