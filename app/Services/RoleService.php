<?php

namespace App\Services;

use App\Repositories\RoleRepository;

class RoleService extends BaseService
{
    protected RoleRepository $roleRepo;

    public function __construct()
    {
        parent::__construct();
        $this->roleRepo = new RoleRepository();
    }

    public function getAllRoles()
    {
        return $this->roleRepo->findAll();
    }

    public function getRoleById(int $id)
    {
        return $this->roleRepo->findById($id);
    }

    public function createRole(array $data)
    {
        return $this->roleRepo->create($data);
    }

    public function updateRole(int $id, array $data)
    {
        return $this->roleRepo->update($id, $data);
    }

    public function deleteRole(int $id)
    {
        // Don't delete core roles
        $role = $this->getRoleById($id);
        if (in_array($role->name, ['super_admin', 'customer', 'cashier', 'branch_manager', 'owner'])) {
            throw new \Exception("Cannot delete core system role.");
        }
        
        $this->roleRepo->clearPermissions($id);
        return $this->roleRepo->softDelete($id);
    }

    public function getRolePermissions(int $roleId)
    {
        return $this->roleRepo->getPermissionsForRole($roleId);
    }

    public function assignPermissionsToRole(int $roleId, array $permissionIds)
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        $this->roleRepo->clearPermissions($roleId);
        
        foreach ($permissionIds as $permId) {
            $this->roleRepo->assignPermission($roleId, $permId);
        }
        
        $db->transComplete();
        
        if ($db->transStatus() === false) {
            throw new \Exception('Failed to assign permissions');
        }
        
        return true;
    }
}
