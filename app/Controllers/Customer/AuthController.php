<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Repositories\UserRepository;
use App\Services\AuthService;

class AuthController extends BaseController
{
    protected AuthService $authService;

    public function __construct()
    {
        $userRepo = new UserRepository();
        $this->authService = new AuthService($userRepo);
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('auth/login');
    }

    public function processLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $remember = (bool)$this->request->getPost('remember');
            $this->authService->login(
                $this->request->getPost('email'),
                $this->request->getPost('password'),
                $this->request->getIPAddress(),
                $remember
            );
            
            // Check pending status for Owner Registration flow
            if (session()->get('account_status') === 'pending') {
                if (hasRole('owner')) {
                    return redirect()->to('/owner/register-cinema')->with('info', 'Please complete your cinema registration to activate your account.');
                }
                // Other pending accounts might just wait for approval
                return redirect()->to('/pending-approval')->with('info', 'Your account is pending approval.');
            }

            // Check if there is a pending staff invitation
            if (session()->has('pending_invitation_token')) {
                $token = session()->get('pending_invitation_token');
                return redirect()->to('/invitation/accept/' . $token);
            }

            // Normal Redirect based on scope/role
            $scopeRole = \App\Services\UserScopeService::getActiveScope()['role'] ?? null;
            $globalRole = null;
            if (hasRole('super_admin')) $globalRole = 'super_admin';
            else if (hasRole('owner')) $globalRole = 'owner';
            else if (hasRole('customer')) $globalRole = 'customer';

            $role = $scopeRole ?? $globalRole;

            if ($role === 'super_admin') {
                return redirect()->to('/admin/dashboard')->with('success', 'Logged in successfully.');
            } else if ($role === 'branch_manager') {
                return redirect()->to('/manager/dashboard')->with('success', 'Logged in successfully.');
            } else if ($role === 'owner') {
                return redirect()->to('/owner/dashboard')->with('success', 'Logged in successfully.');
            } else if ($role === 'cashier') {
                return redirect()->to('/admin/cashier/pos')->with('success', 'Logged in successfully.');
            } else {
                return redirect()->to('/')->with('success', 'Logged in successfully.');
            }
        } catch (\Exception $e) {
            log_message('error', 'LOGIN EXCEPTION: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('auth/register');
    }

    public function processRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $hasInvitation = session()->has('pending_invitation_token');
            
            $this->authService->register([
                'name'           => $this->request->getPost('name'),
                'email'          => $this->request->getPost('email'),
                'password'       => $this->request->getPost('password'),
                'phone'          => $this->request->getPost('phone'),
                'status'         => 'active',
                'account_status' => 'active'
            ]);
            
            if ($hasInvitation) {
                return redirect()->to('/login')->with('success', 'Registration successful. Please login to accept your staff invitation.');
            }
            
            return redirect()->to('/login')->with('success', 'Registration successful. Please login.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function ownerRegister()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('auth/owner_register');
    }

    public function processOwnerRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $db = \Config\Database::connect();
            $db->transStart();
            
            // Note: In AuthService::register it creates a customer role. 
            // We should use userRepo directly or pass a role parameter.
            // Let's do it manually for owner to ensure pending status and correct role.
            $userRepo = new UserRepository();
            
            $userId = $userRepo->create([
                'name'     => $this->request->getPost('name'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'phone'    => $this->request->getPost('phone') ?? '',
                'status'   => 'active',
                'account_status' => 'pending'
            ]);
            
            $ownerRole = $db->table('roles')->where('name', 'owner')->get()->getRow();
            $db->table('user_roles')->insert([
                'user_id' => $userId,
                'role_id' => $ownerRole->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            $db->transComplete();

            return redirect()->to('/login')->with('success', 'Owner registration successful. Please login to continue cinema registration.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function logout()
    {
        $this->authService->logout();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }

    public function forgotPassword()
    {
        return view('auth/forgot-password');
    }

    public function processForgotPassword()
    {
        $rules = ['email' => 'required|valid_email'];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->authService->forgotPassword($this->request->getPost('email'));
        return redirect()->back()->with('success', 'If your email is registered, you will receive a password reset link.');
    }

    public function resetPassword($token)
    {
        return view('auth/reset-password', ['token' => $token]);
    }

    public function processResetPassword()
    {
        $rules = [
            'token'            => 'required',
            'password'         => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->authService->resetPassword($this->request->getPost('token'), $this->request->getPost('password'));
            return redirect()->to('/login')->with('success', 'Password has been reset successfully. You can now login.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
