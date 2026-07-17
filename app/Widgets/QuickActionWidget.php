<?php

namespace App\Widgets;

use App\Services\Context\DashboardContext;

class QuickActionWidget extends BaseWidget
{
    protected string $id = 'quick_action';
    protected string $title = 'Quick Actions';
    protected string $icon = 'ri-flashlight-line';
    protected int $order = 5;
    protected string $slot = 'sidebar';

    public function load(): void
    {
    }

    public function render(): string
    {
        return view('widgets/quick_action', [
            'widget' => $this,
            'state' => $this->context->dashboardState
        ]);
    }
}
