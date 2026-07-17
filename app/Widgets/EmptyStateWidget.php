<?php

namespace App\Widgets;

use App\Services\Context\DashboardContext;

class EmptyStateWidget extends BaseWidget
{
    protected string $id = 'empty_state';
    protected string $title = 'Welcome to Workspace';
    protected string $icon = 'ri-rocket-line';
    protected int $order = 2;
    protected string $slot = 'main';

    public function authorize(DashboardContext $context, \App\Services\Permission\PermissionResolver $permissionResolver): bool
    {
        return $context->dashboardState === \App\Services\DashboardStateService::STATE_APPROVED;
    }

    public function load(): void
    {
    }

    public function render(): string
    {
        return view('widgets/empty_state', [
            'widget' => $this,
            'state' => $this->context->dashboardState
        ]);
    }
}
