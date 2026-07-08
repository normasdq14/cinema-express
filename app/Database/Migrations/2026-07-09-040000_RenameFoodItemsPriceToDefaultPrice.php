<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameFoodItemsPriceToDefaultPrice extends Migration
{
    public function up()
    {
        // Rename 'price' column to 'default_price'
        if ($this->db->fieldExists('price', 'food_items')) {
            $this->forge->modifyColumn('food_items', [
                'price' => [
                    'name' => 'default_price',
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
                ],
            ]);
        }

        // Remove 'stock' column if exists (stock is managed per-cinema in food_item_cinemas)
        if ($this->db->fieldExists('stock', 'food_items')) {
            $this->forge->dropColumn('food_items', 'stock');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('default_price', 'food_items')) {
            $this->forge->modifyColumn('food_items', [
                'default_price' => [
                    'name' => 'price',
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
                ],
            ]);
        }

        if (!$this->db->fieldExists('stock', 'food_items')) {
            $this->forge->addColumn('food_items', [
                'stock' => ['type' => 'INT', 'constraint' => 11, 'default' => 0, 'after' => 'price'],
            ]);
        }
    }
}
