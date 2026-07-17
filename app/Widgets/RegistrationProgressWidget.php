<?php

namespace App\Widgets;

use App\Services\Context\DashboardContext;

class RegistrationProgressWidget extends BaseWidget
{
    protected string $id = 'registration_progress';
    protected string $title = 'Registration Progress';
    protected string $icon = 'ri-file-list-3-line';
    protected int $order = 1;
    protected string $slot = 'main';

    public function authorize(DashboardContext $context, \App\Services\Permission\PermissionResolver $permissionResolver): bool
    {
        return in_array($context->dashboardState, [
            \App\Services\DashboardStateService::STATE_PENDING_REGISTRATION,
            \App\Services\DashboardStateService::STATE_NEED_REVISION
        ]);
    }

    public function load(): void
    {
        // Load registration data for the view
    }

    public function render(): string
    {
        return view('widgets/registration_progress', [
            'widget' => $this,
            'user' => $this->context->user
        ]);
    }
}
