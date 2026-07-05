<?php

namespace App\Services\Workspace;

use App\Services\Context\DashboardContext;

interface WorkspaceInterface
{
    public function getVersion(): string;
    public function getLayout(DashboardContext $context): string;
    public function getWidgetRegistry(): \App\Services\Widget\WidgetRegistry;
}
