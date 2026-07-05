<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\PermissionService;

class PermissionController extends BaseController
{
    protected PermissionService $permissionService;

    public function __construct()
    {
        $this->permissionService = new PermissionService();
    }

    public function index()
    {
        $permissions = $this->permissionService->getAllPermissions();
        return view('admin/permissions/index', [
            'permissions' => $permissions,
            'title' => 'Manage Permissions',
            'breadcrumbs' => ['Permissions' => '#']
        ]);
    }

    public function store()
    {
        $rules = ['name' => 'required|min_length[3]|is_unique[permissions.name]'];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->permissionService->createPermission(['name' => $this->request->getPost('name')]);
        return redirect()->to('/admin/permissions')->with('success', 'Permission created successfully.');
    }

    public function delete($id)
    {
        $this->permissionService->deletePermission($id);
        return redirect()->to('/admin/permissions')->with('success', 'Permission deleted successfully.');
    }
}
