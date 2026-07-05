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
        $headerActions = '
            <a href="'.base_url('admin/roles/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-plus"></i> Create New Role
            </a>
        ';

        return view('admin/roles/index', [
            'roles'          => $roles,
            'title'          => 'Manage Roles',
            'breadcrumbs'    => ['Roles' => '#'],
            'header_actions' => $headerActions
        ]);
    }

    public function create()
    {
        $permissions = $this->permissionService->getAllPermissions();

        $headerActions = '
            <a href="'.base_url('admin/roles').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        ';

        return view('admin/roles/form', [
            'role'           => null,
            'permissions'    => $permissions,
            'rolePermIds'    => [],
            'title'          => 'Create New Role',
            'breadcrumbs'    => [
                'Roles'  => base_url('admin/roles'),
                'Create' => '#'
            ],
            'header_actions' => $headerActions
        ]);
    }

    public function store()
    {
        $rules = ['name' => 'required|min_length[3]|is_unique[roles.name]'];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleId = $this->roleService->createRole(['name' => $this->request->getPost('name')]);
        
        $permissions = $this->request->getPost('permissions') ?? [];
        if (!empty($permissions)) {
            $this->roleService->assignPermissionsToRole($roleId, $permissions);
        }

        return redirect()->to('/admin/roles')->with('success', 'Role created successfully.');
    }

    public function edit($id)
    {
        $role = $this->roleService->getRoleById($id);
        if (!$role) return redirect()->to('/admin/roles')->with('error', 'Role not found.');
        
        $permissions = $this->permissionService->getAllPermissions();
        $rolePermissions = $this->roleService->getRolePermissions($id);
        
        $rolePermIds = array_map(function($p) { return $p->id; }, $rolePermissions);

        $headerActions = '
            <a href="'.base_url('admin/roles').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        ';

        return view('admin/roles/form', [
            'role'           => $role, 
            'permissions'    => $permissions,
            'rolePermIds'    => $rolePermIds,
            'title'          => 'Edit Role',
            'breadcrumbs'    => [
                'Roles' => base_url('admin/roles'),
                'Edit'  => '#'
            ],
            'header_actions' => $headerActions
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
