<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $modules = ['movies', 'cinemas', 'studios', 'seats', 'schedules', 'bookings', 'payments', 'tickets', 'vouchers', 'users', 'reports'];
        $actions = ['view', 'create', 'edit', 'delete'];

        $data = [];
        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $data[] = [
                    'name' => "{$module}.{$action}",
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
        }
        
        // Custom specific permissions
        $data[] = ['name' => 'tickets.validate', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $data[] = ['name' => 'dashboard.view', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];

        $this->db->table('permissions')->ignore(true)->insertBatch($data);
    }
}
