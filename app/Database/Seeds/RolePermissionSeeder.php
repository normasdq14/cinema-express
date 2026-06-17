<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        $roles = $this->db->table('roles')->get()->getResult();
        $permissions = $this->db->table('permissions')->get()->getResult();

        $superAdminId = null;
        $ownerId = null;
        $branchManagerId = null;
        $cashierId = null;
        
        foreach ($roles as $role) {
            if ($role->name === 'super_admin') $superAdminId = $role->id;
            if ($role->name === 'owner') $ownerId = $role->id;
            if ($role->name === 'branch_manager') $branchManagerId = $role->id;
            if ($role->name === 'cashier') $cashierId = $role->id;
        }

        $data = [];
        
        foreach ($permissions as $perm) {
            // Super Admin gets all
            if ($superAdminId) {
                $data[] = ['role_id' => $superAdminId, 'permission_id' => $perm->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
            }
            
            // Owner gets view all and reports
            if ($ownerId && (strpos($perm->name, '.view') !== false || strpos($perm->name, 'reports.') !== false || $perm->name === 'dashboard.view')) {
                $data[] = ['role_id' => $ownerId, 'permission_id' => $perm->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
            }
            
            // Branch manager gets specific
            if ($branchManagerId && !in_array($perm->name, ['users.create', 'users.edit', 'users.delete'])) {
                 $data[] = ['role_id' => $branchManagerId, 'permission_id' => $perm->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
            }
            
            // Cashier gets ticket validation
            if ($cashierId && in_array($perm->name, ['tickets.validate', 'dashboard.view'])) {
                $data[] = ['role_id' => $cashierId, 'permission_id' => $perm->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
            }
        }

        if (!empty($data)) {
            $this->db->table('role_permissions')->ignore(true)->insertBatch($data);
        }
    }
}
