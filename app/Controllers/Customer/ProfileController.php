<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Services\UserManagementService;

class ProfileController extends BaseController
{
    protected UserManagementService $userService;

    public function __construct()
    {
        $this->userService = new UserManagementService();
    }

    public function index()
    {
        $userId = session('userId');
        try {
            $detail = $this->userService->getUserDetail((int) $userId);
            return view('customer/profile/index', [
                'user'       => $detail->user,
                'userRoles'  => $detail->roles,
                'membership' => $detail->membership,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url())->with('error', $e->getMessage());
        }
    }

    public function update()
    {
        $userId = session('userId');

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
        ];

        if (!empty($this->request->getPost('password'))) {
            $rules['password']         = 'min_length[8]';
            $rules['confirm_password'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->userService->updateProfile((int) $userId, $this->request->getPost());

            // Update session name
            session()->set('userName', $this->request->getPost('name'));

            return redirect()->to(base_url('profile'))->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}
