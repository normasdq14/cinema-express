<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\AuthLibrary;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first.');
        }

        if (empty($arguments)) {
            return;
        }

        $activeRole = \App\Services\UserScopeService::getActiveScope()['role'] ?? null;
        $hasRole = false;

        foreach ($arguments as $role) {
            if ($activeRole === $role) {
                $hasRole = true;
                break;
            }
        }

        // Fallback to AuthLibrary global roles if they are a super_admin trying to access global resources
        if (!$hasRole) {
            $auth = new AuthLibrary();
            foreach ($arguments as $role) {
                if ($auth->hasRole($role)) {
                    $hasRole = true;
                    break;
                }
            }
        }

        if (!$hasRole) {
            return redirect()->back()->with('error', 'You do not have the required role in your current scope to access this page.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
