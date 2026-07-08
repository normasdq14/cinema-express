<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixSeatsTableColumns extends Migration
{
    public function up()
    {
        // Rename 'row_letter' to 'seat_row'
        if ($this->db->fieldExists('row_letter', 'seats')) {
            $this->forge->modifyColumn('seats', [
                'row_letter' => [
                    'name' => 'seat_row',
                    'type' => 'VARCHAR',
                    'constraint' => '5',
                ],
            ]);
        }

        // Add 'type' column if not exists
        if (!$this->db->fieldExists('type', 'seats')) {
            $this->forge->addColumn('seats', [
                'type' => [
                    'type' => 'ENUM',
                    'constraint' => ['regular', 'vip', 'premium', 'sweetbox', 'disabled'],
                    'default' => 'regular',
                    'after' => 'seat_number',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('seat_row', 'seats')) {
            $this->forge->modifyColumn('seats', [
                'seat_row' => [
                    'name' => 'row_letter',
                    'type' => 'VARCHAR',
                    'constraint' => '2',
                ],
            ]);
        }

        if ($this->db->fieldExists('type', 'seats')) {
            $this->forge->dropColumn('seats', 'type');
        }
    }
}
