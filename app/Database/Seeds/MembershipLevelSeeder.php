<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MembershipLevelSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Silver', 'min_transactions' => 0, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Gold', 'min_transactions' => 11, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Platinum', 'min_transactions' => 31, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('membership_levels')->ignore(true)->insertBatch($data);
    }
}
