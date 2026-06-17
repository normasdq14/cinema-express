<?php

namespace App\Repositories;

use App\Models\RoleModel;

class RoleRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new RoleModel();
    }

    public function findByName(string $name)
    {
        return $this->model->where('name', $name)->first();
    }

    public function getPermissionsForRole(int $roleId)
    {
        $db = \Config\Database::connect();
        return $db->table('role_permissions')
            ->select('permissions.*')
            ->join('permissions', 'permissions.id = role_permissions.permission_id')
            ->where('role_permissions.role_id', $roleId)
            ->get()
            ->getResult();
    }

    public function assignPermission(int $roleId, int $permissionId)
    {
        $db = \Config\Database::connect();
        // Check if exists
        $exists = $db->table('role_permissions')
            ->where('role_id', $roleId)
            ->where('permission_id', $permissionId)
            ->countAllResults();

        if ($exists === 0) {
            $db->table('role_permissions')->insert([
                'role_id' => $roleId,
                'permission_id' => $permissionId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    public function removePermission(int $roleId, int $permissionId)
    {
        $db = \Config\Database::connect();
        $db->table('role_permissions')
            ->where('role_id', $roleId)
            ->where('permission_id', $permissionId)
            ->delete();
    }

    public function clearPermissions(int $roleId)
    {
        $db = \Config\Database::connect();
        $db->table('role_permissions')->where('role_id', $roleId)->delete();
    }
}
