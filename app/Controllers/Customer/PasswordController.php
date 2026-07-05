<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use CodeIgniter\Database\Exceptions\DatabaseException;

class PasswordController extends BaseController
{
    public function changePassword()
    {
        return view('auth/change_password', [
            'title' => 'Change Password',
        ]);
    }

    public function processChangePassword()
    {
        $rules = [
            'password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $userId = session()->get('userId');
        $db = \Config\Database::connect();
        
        try {
            $db->table('users')->where('id', $userId)->update([
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'must_change_password' => 0,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            session()->set('must_change_password', false);
            
            $scopeRole = \App\Services\UserScopeService::getActiveScope()['role'] ?? null;
            $globalRole = null;
            if (hasRole('super_admin')) $globalRole = 'super_admin';
            else if (hasRole('owner')) $globalRole = 'owner';
            else if (hasRole('customer')) $globalRole = 'customer';

            $role = $scopeRole ?? $globalRole;

            $successMsg = 'Password successfully changed. You can now access your dashboard.';
            if ($role === 'super_admin') {
                return redirect()->to('/admin/dashboard')->with('success', $successMsg);
            } else if ($role === 'branch_manager') {
                return redirect()->to('/manager/dashboard')->with('success', $successMsg);
            } else if ($role === 'owner') {
                return redirect()->to('/owner/dashboard')->with('success', $successMsg);
            } else if ($role === 'cashier') {
                return redirect()->to('/admin/cashier')->with('success', $successMsg);
            } else {
                return redirect()->to('/profile')->with('success', $successMsg);
            }
        } catch (DatabaseException $e) {
            return redirect()->back()->with('error', 'Failed to update password. Please try again.');
        }
    }
}
