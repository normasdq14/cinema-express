<?php

namespace App\Widgets;

use App\Services\AnalyticsService;
use App\Services\Context\DashboardContext;
use App\Services\Permission\PermissionResolver;

class TableAnalyticsWidget extends BaseWidget
{
    protected string $id = 'table_analytics';
    protected string $title = 'Revenue Trend Table (30 Days)';
    protected string $icon = 'fa-solid fa-table';
    protected int $order = 25;
    protected string $slot = 'main';

    protected array $chartData = [];

    public function authorize(DashboardContext $context, PermissionResolver $permissionResolver): bool
    {
        return $context->dashboardState === \App\Services\DashboardStateService::STATE_ACTIVE;
    }

    public function load(): void
    {
        $analyticsService = new AnalyticsService();
        $this->chartData = $analyticsService->getRevenueChart(30, $this->context->analyticsContext->cinemaId);
    }

    public function render(): string
    {
        return view('widgets/table_analytics', [
            'widget' => $this,
            'chartData' => $this->chartData
        ]);
    }
}
