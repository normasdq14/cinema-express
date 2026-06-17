<?php

namespace App\Services;

use App\Repositories\PermissionRepository;

class PermissionService extends BaseService
{
    protected PermissionRepository $permRepo;

    public function __construct()
    {
        parent::__construct();
        $this->permRepo = new PermissionRepository();
    }

    public function getAllPermissions()
    {
        return $this->permRepo->findAll();
    }

    public function createPermission(array $data)
    {
        return $this->permRepo->create($data);
    }

    public function deletePermission(int $id)
    {
        return $this->permRepo->softDelete($id);
    }
}
