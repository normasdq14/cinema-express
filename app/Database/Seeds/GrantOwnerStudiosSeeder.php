<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GrantOwnerStudiosSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $role = $db->table('roles')->where('name', 'owner')->get()->getRow();
        
        if (!$role) {
            echo "Owner role not found.\n";
            return;
        }

        $permissions = ['studios.create', 'studios.edit', 'studios.delete', 'studios.view', 'studios.manage'];

        foreach ($permissions as $p) {
            $perm = $db->table('permissions')->where('name', $p)->get()->getRow();
            
            if (!$perm) {
                $db->table('permissions')->insert([
                    'name' => $p,
                    'description' => "Manage $p",
                    'module' => 'studios',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                $permId = $db->insertID();
                $perm = (object)['id' => $permId];
                echo "Created permission $p.\n";
            }
            
            $exists = $db->table('role_permissions')
                ->where('role_id', $role->id)
                ->where('permission_id', $perm->id)
                ->countAllResults();
                
            if ($exists == 0) {
                $db->table('role_permissions')->insert([
                    'role_id' => $role->id,
                    'permission_id' => $perm->id
                ]);
                echo "Granted $p to owner.\n";
            } else {
                echo "Owner already has $p.\n";
            }
        }
    }
}
