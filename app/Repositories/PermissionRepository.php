<?php

namespace App\Repositories;

use App\Models\PermissionModel;

class PermissionRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new PermissionModel();
    }

    public function findByName(string $name)
    {
        return $this->model->where('name', $name)->first();
    }

    public function getPermissionsForUser(int $userId)
    {
        $db = \Config\Database::connect();
        return $db->table('permissions')
            ->select('permissions.name')
            ->join('role_permissions', 'role_permissions.permission_id = permissions.id')
            ->join('user_roles', 'user_roles.role_id = role_permissions.role_id')
            ->where('user_roles.user_id', $userId)
            ->groupBy('permissions.name')
            ->get()
            ->getResult();
    }

    public function getRolesForUser(int $userId)
    {
        $db = \Config\Database::connect();
        return $db->table('roles')
            ->select('roles.name')
            ->join('user_roles', 'user_roles.role_id = roles.id')
            ->where('user_roles.user_id', $userId)
            ->get()
            ->getResult();
    }
}
