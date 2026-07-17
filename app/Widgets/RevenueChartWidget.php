<?php

namespace App\Widgets;

use App\Services\AnalyticsService;
use App\Services\Context\DashboardContext;
use App\Services\Permission\PermissionResolver;

class RevenueChartWidget extends BaseWidget
{
    protected string $id = 'revenue_chart';
    protected string $title = 'Revenue Trend (30 Days)';
    protected string $icon = 'fa-solid fa-chart-line';
    protected int $order = 20;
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
        return view('widgets/revenue_chart', [
            'widget' => $this,
            'chartData' => $this->chartData
        ]);
    }
}
