<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\UserManagementService;

class UserController extends BaseController
{
    protected UserManagementService $userService;

    public function __construct()
    {
        $this->userService = new UserManagementService();
    }

    public function index()
    {
        $filters = [
            'search' => $this->request->getGet('search'),
            'status' => $this->request->getGet('status'),
        ];

        $users = $this->userService->getAllUsers($filters, 15);

        $headerActions = '';
        if (can('users.create')) {
            $headerActions = '
                <a href="'.base_url('admin/users/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
                    <i class="fa-solid fa-plus"></i> Add User
                </a>
            ';
        }

        return view('admin/users/index', [
            'title'          => 'User Management',
            'breadcrumbs'    => ['Users' => '#'],
            'header_actions' => $headerActions,
            'users'          => $users,
            'pager'          => model(\App\Models\UserModel::class)->pager,
            'filters'        => $filters,
        ]);
    }

    public function create()
    {
        $headerActions = '
            <a href="'.base_url('admin/users').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        ';

        return view('admin/users/form', [
            'title'          => 'Add New User',
            'breadcrumbs'    => ['Users' => base_url('admin/users'), 'Add New' => '#'],
            'header_actions' => $headerActions,
            'user'           => null,
            'userRoles'      => [],
            'roles'          => $this->userService->getAllRoles(),
            'memberships'    => $this->userService->getAllMembershipLevels(),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'status'   => 'required|in_list[active,banned]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $data = $this->request->getPost();
            $data['roles'] = $this->request->getPost('roles') ?? [];

            $this->userService->createUser($data);
            return redirect()->to(base_url('admin/users'))->with('success', 'User created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $detail = $this->userService->getUserDetail($id);
            $headerActions = '';
            if (can('users.edit')) {
                $headerActions .= '
                    <a href="'.base_url('admin/users/edit/'.$id).'" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                ';
            }
            $headerActions .= '
                <a href="'.base_url('admin/users').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            ';

            return view('admin/users/show', [
                'title'          => 'User Detail',
                'breadcrumbs'    => ['Users' => base_url('admin/users'), 'Detail' => '#'],
                'header_actions' => $headerActions,
                'user'           => $detail->user,
                'userRoles'      => $detail->roles,
                'membership'     => $detail->membership,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/users'))->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $detail = $this->userService->getUserDetail($id);
            $headerActions = '
                <a href="'.base_url('admin/users').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            ';

            return view('admin/users/form', [
                'title'          => 'Edit User',
                'breadcrumbs'    => ['Users' => base_url('admin/users'), 'Edit' => '#'],
                'header_actions' => $headerActions,
                'user'           => $detail->user,
                'userRoles'      => array_map(fn($r) => $r->id, $detail->roles),
                'roles'          => $this->userService->getAllRoles(),
                'memberships'    => $this->userService->getAllMembershipLevels(),
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/users'))->with('error', $e->getMessage());
        }
    }

    public function update($id)
    {
        $rules = [
            'name'   => 'required|min_length[3]|max_length[100]',
            'status' => 'required|in_list[active,banned]',
        ];

        if (!empty($this->request->getPost('password'))) {
            $rules['password']         = 'min_length[8]';
            $rules['confirm_password'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $data          = $this->request->getPost();
            $data['roles'] = $this->request->getPost('roles') ?? [];

            $this->userService->updateUser((int) $id, $data);
            return redirect()->to(base_url('admin/users'))->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->userService->deleteUser((int) $id);
            return redirect()->to(base_url('admin/users'))->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/users'))->with('error', $e->getMessage());
        }
    }

    public function ban($id)
    {
        $this->userService->banUser((int) $id);
        return redirect()->back()->with('success', 'User has been banned.');
    }

    public function unban($id)
    {
        $this->userService->unbanUser((int) $id);
        return redirect()->back()->with('success', 'User has been unbanned.');
    }
}
