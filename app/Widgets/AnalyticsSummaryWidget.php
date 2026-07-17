<?php

namespace App\Widgets;

use App\Services\AnalyticsService;
use App\Services\Context\DashboardContext;
use App\Services\Permission\PermissionResolver;

class AnalyticsSummaryWidget extends BaseWidget
{
    protected string $id = 'analytics_summary';
    protected string $title = 'Analytics Summary';
    protected string $icon = 'ri-bar-chart-box-line';
    protected int $order = 10;
    protected string $slot = 'header';

    protected array $stats = [];

    public function authorize(DashboardContext $context, PermissionResolver $permissionResolver): bool
    {
        return $context->dashboardState === \App\Services\DashboardStateService::STATE_ACTIVE;
    }

    public function load(): void
    {
        $analyticsService = new AnalyticsService();
        // Uses the context's cinemaId inside the service
        $this->stats = $analyticsService->getSummaryStats($this->context->analyticsContext->cinemaId);
    }

    public function render(): string
    {
        return view('widgets/analytics_summary', [
            'widget' => $this,
            'stats' => $this->stats
        ]);
    }
}
