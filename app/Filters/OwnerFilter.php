<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Services\CinemaContext;
use App\Services\UserScopeService;

class OwnerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login to continue.');
        }

        $activeScope = UserScopeService::getActiveScope();
        $role = $activeScope['role'] ?? null;

        // Super admin might want to test owner views, but strictly speaking this is for owners
        if (!in_array($role, ['owner', 'branch_manager']) && !hasRole('super_admin')) {
            return redirect()->to('/')->with('error', 'Unauthorized access.');
        }

        // Ensure user has an active cinema context
        // Exception: they can visit /owner/setup to create one, or /admin/dashboard to fallback
        $path = $request->getUri()->getPath();
        if (!CinemaContext::id() && strpos($path, 'owner/setup') === false) {
            return redirect()->to('/admin/dashboard')->with('error', 'No active cinema context. Please configure your cinema first.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
