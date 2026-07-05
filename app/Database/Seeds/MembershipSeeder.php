<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MembershipSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'             => 'Bronze',
                'min_transactions' => 0,
            ],
            [
                'name'             => 'Silver',
                'min_transactions' => 5,
            ],
            [
                'name'             => 'Gold',
                'min_transactions' => 15,
            ]
        ];

        // Check if levels already exist
        $count = $this->db->table('membership_levels')->countAllResults();
        if ($count == 0) {
            $this->db->table('membership_levels')->insertBatch($data);
            echo "Membership levels seeded successfully.\n";
        } else {
            echo "Membership levels already exist.\n";
        }
    }
}
