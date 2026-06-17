<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\RoleService;
use App\Services\PermissionService;

class RoleController extends BaseController
{
    protected RoleService $roleService;
    protected PermissionService $permissionService;

    public function __construct()
    {
        $this->roleService = new RoleService();
        $this->permissionService = new PermissionService();
    }

    public function index()
    {
        $roles = $this->roleService->getAllRoles();
        return view('admin/roles/index', ['roles' => $roles]);
    }

    public function create()
    {
        return view('admin/roles/form', ['role' => null]);
    }

    public function store()
    {
        $rules = ['name' => 'required|min_length[3]|is_unique[roles.name]'];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->roleService->createRole(['name' => $this->request->getPost('name')]);
        return redirect()->to('/admin/roles')->with('success', 'Role created successfully.');
    }

    public function edit($id)
    {
        $role = $this->roleService->getRoleById($id);
        if (!$role) return redirect()->to('/admin/roles')->with('error', 'Role not found.');
        
        $permissions = $this->permissionService->getAllPermissions();
        $rolePermissions = $this->roleService->getRolePermissions($id);
        
        $rolePermIds = array_map(function($p) { return $p->id; }, $rolePermissions);

        return view('admin/roles/form', [
            'role' => $role, 
            'permissions' => $permissions,
            'rolePermIds' => $rolePermIds
        ]);
    }

    public function update($id)
    {
        $rules = ['name' => "required|min_length[3]|is_unique[roles.name,id,{$id}]"];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->roleService->updateRole($id, ['name' => $this->request->getPost('name')]);
        
        // Handle permissions
        $permissions = $this->request->getPost('permissions') ?? [];
        $this->roleService->assignPermissionsToRole($id, $permissions);

        return redirect()->to('/admin/roles')->with('success', 'Role updated successfully.');
    }

    public function delete($id)
    {
        try {
            $this->roleService->deleteRole($id);
            return redirect()->to('/admin/roles')->with('success', 'Role deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to('/admin/roles')->with('error', $e->getMessage());
        }
    }
}
