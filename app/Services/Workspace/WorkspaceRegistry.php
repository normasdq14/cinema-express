<?php

namespace App\Services\Workspace;

use App\Services\Context\DashboardContext;

class WorkspaceRegistry
{
    protected array $workspaces = [];

    public function __construct()
    {
        $this->registerWorkspaces();
    }

    protected function registerWorkspaces()
    {
        $this->workspaces = [
            'admin' => new \App\Services\Workspace\AdminWorkspace(),
            'owner' => new \App\Services\Workspace\OwnerWorkspace(),
            'branch_manager' => new \App\Services\Workspace\BranchManagerWorkspace(),
        ];
    }

    public function resolveWorkspace(DashboardContext $context): ?WorkspaceInterface
    {
        $role = $context->scope ?? 'customer';
        
        if (isset($this->workspaces[$role])) {
            return $this->workspaces[$role];
        }

        return null;
    }
}
