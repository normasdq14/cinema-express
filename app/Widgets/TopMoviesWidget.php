<?php

namespace App\Widgets;

use App\Services\AnalyticsService;
use App\Services\Context\DashboardContext;
use App\Services\Permission\PermissionResolver;

class TopMoviesWidget extends BaseWidget
{
    protected string $id = 'top_movies';
    protected string $title = 'Top 5 Performing Movies';
    protected string $icon = 'fa-solid fa-trophy';
    protected int $order = 30;
    protected string $slot = 'sidebar';

    protected array $topMovies = [];

    public function authorize(DashboardContext $context, PermissionResolver $permissionResolver): bool
    {
        return $context->dashboardState === \App\Services\DashboardStateService::STATE_ACTIVE;
    }

    public function load(): void
    {
        $analyticsService = new AnalyticsService();
        $this->topMovies = $analyticsService->getTopMovies(5, $this->context->analyticsContext->cinemaId);
    }

    public function render(): string
    {
        return view('widgets/top_movies', [
            'widget' => $this,
            'topMovies' => $this->topMovies
        ]);
    }
}
