<?php

namespace App\Services\Workspace;

use App\Services\Context\DashboardContext;

class WorkspaceEngine
{
    protected WorkspaceRegistry $registry;

    public function __construct(WorkspaceRegistry $registry)
    {
        $this->registry = $registry;
    }

    public function loadWorkspace(DashboardContext $context): ?WorkspaceInterface
    {
        return $this->registry->resolveWorkspace($context);
    }
}
