<?php

namespace App\Services\Workspace;

use App\Services\Context\DashboardContext;
use App\Services\DashboardStateService;
use App\Services\Widget\WidgetRegistry;

class OwnerWorkspace implements WorkspaceInterface
{
    public function getVersion(): string
    {
        return 'v1';
    }

    public function getLayout(DashboardContext $context): string
    {
        if ($context->dashboardState === DashboardStateService::STATE_PENDING_REGISTRATION) {
            return 'compact';
        }
        return 'grid_3_col';
    }

    public function getWidgetRegistry(): WidgetRegistry
    {
        $registry = new WidgetRegistry();
        $registry->register(new \App\Widgets\RegistrationProgressWidget());
        // $registry->register(new \App\Widgets\QuickActionWidget());
        $registry->register(new \App\Widgets\EmptyStateWidget());
        $registry->register(new \App\Widgets\AnalyticsSummaryWidget());
        $registry->register(new \App\Widgets\RevenueChartWidget());
        $registry->register(new \App\Widgets\TopMoviesWidget());
        $registry->register(new \App\Widgets\TableAnalyticsWidget());
        return $registry;
    }
}
