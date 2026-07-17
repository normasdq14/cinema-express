<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Services\Context\DashboardContext;
use App\Services\DashboardStateService;
use App\Services\Workspace\WorkspaceRegistry;
use App\Services\Workspace\WorkspaceEngine;
use App\Services\Widget\WidgetService;
use App\Services\Layout\LayoutEngine;
use App\Services\CinemaContext;

class DashboardController extends BaseController
{
    public function index()
    {
        // 1. Build DashboardContext
        $userRepo = new \App\Repositories\UserRepository();
        $user = $userRepo->findById(session()->get('userId'));
        
        $authLib = new \App\Libraries\AuthLibrary();
        $roles = $authLib->getRoles();
        $primaryRole = 'customer';
        
        if (in_array('super_admin', $roles)) {
            $primaryRole = 'admin';
        } elseif (in_array('owner', $roles)) {
            $primaryRole = 'owner';
        } elseif (in_array('branch_manager', $roles)) {
            $primaryRole = 'branch_manager';
        }
        
        $cinemaId = \App\Services\CinemaContext::id();
        $cinemaRepo = new \App\Repositories\CinemaRepository();

        // Untuk owner: jika scope belum di-set (cinemaId null), fallback ke cinemas.owner_user_id
        if (!$cinemaId && in_array($primaryRole, ['owner', 'branch_manager'])) {
            $db = \Config\Database::connect();
            $ownedCinema = $db->table('cinemas')
                ->select('id')
                ->where('owner_user_id', session()->get('userId'))
                ->where('deleted_at', null)
                ->get()
                ->getRow();
            if ($ownedCinema) {
                $cinemaId = $ownedCinema->id;
                // Sync scope ke session agar request berikutnya sudah benar
                \App\Services\UserScopeService::setActiveScope([
                    'scope_id'   => null,
                    'cinema_id'  => $cinemaId,
                    'role'       => $primaryRole,
                    'department' => 'Management',
                ]);
            }
        }

        $cinema = $cinemaId ? $cinemaRepo->findById($cinemaId) : null;

        $role = $primaryRole;

        $stateService = new DashboardStateService();
        $state = $stateService->determineState($user, $role);

        $context = new DashboardContext(
            $user,
            $cinema,
            $primaryRole, // scope
            null, // department
            [], // permissions
            $state
        );

        // 2. Resolve Workspace
        $registry = new WorkspaceRegistry();
        $workspaceEngine = new WorkspaceEngine($registry);
        $workspace = $workspaceEngine->loadWorkspace($context);

        if (!$workspace) {
            return redirect()->to('/')->with('error', 'No workspace available for your role.');
        }

        // 3. Render Widgets
        $widgetService = new WidgetService();
        $renderedSlots = $widgetService->renderWidgets($workspace->getWidgetRegistry(), $context);

        // 4. Render Layout
        $layoutEngine = new LayoutEngine();
        $layoutHtml = $layoutEngine->render($workspace->getLayout($context), $renderedSlots);

        // 5. Output View
        return view('owner/dashboard/index', [
            'title' => 'Workspace Dashboard',
            'layoutHtml' => $layoutHtml
        ]);
    }
}
