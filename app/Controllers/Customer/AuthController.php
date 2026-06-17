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
            
            // Redirect based on role
            if (hasRole('super_admin') || hasRole('owner') || hasRole('branch_manager') || hasRole('cashier')) {
                return redirect()->to('/admin/dashboard')->with('success', 'Logged in successfully.');
            } else {
                return redirect()->to('/profile')->with('success', 'Logged in successfully.');
            }
        } catch (\Exception $e) {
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
            $this->authService->register([
                'name'     => $this->request->getPost('name'),
                'email'    => $this->request->getPost('email'),
                'password' => $this->request->getPost('password'),
                'phone'    => $this->request->getPost('phone'),
                'status'   => 'active' // Auto active for now, change if email verification is implemented
            ]);
            
            return redirect()->to('/login')->with('success', 'Registration successful. Please login.');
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
