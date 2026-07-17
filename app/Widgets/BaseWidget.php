<?php

namespace App\Widgets;

use App\Services\Context\DashboardContext;
use App\Services\Permission\PermissionResolver;

abstract class BaseWidget implements WidgetInterface
{
    protected string $id;
    protected string $title;
    protected string $icon = '';
    protected int $order = 0;
    protected string $slot = 'main';
    protected array $requiredPermissions = [];
    
    protected DashboardContext $context;
    protected string $visibilityState = PermissionResolver::STATE_HIDDEN;

    public function getId(): string
    {
        return $this->id;
    }

    public function getOrder(): int
    {
        return $this->order;
    }

    public function getSlot(): string
    {
        return $this->slot;
    }

    public function initialize(DashboardContext $context): void
    {
        $this->context = $context;
    }

    public function authorize(DashboardContext $context, PermissionResolver $permissionResolver): bool
    {
        if (empty($this->requiredPermissions)) {
            $this->visibilityState = PermissionResolver::STATE_VISIBLE;
            return true;
        }

        foreach ($this->requiredPermissions as $perm) {
            $state = $permissionResolver->resolve($perm, $context);
            if ($state === PermissionResolver::STATE_VISIBLE) {
                $this->visibilityState = $state;
                return true;
            }
        }
        
        $this->visibilityState = PermissionResolver::STATE_HIDDEN;
        return false;
    }

    public function renderError(\Throwable $e): string
    {
        log_message('error', "Widget [{$this->id}] failed to render: " . $e->getMessage());
        
        return "
        <div class=\"bg-zinc-800 border border-zinc-700/50 rounded-xl p-6 text-center\">
            <div class=\"inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-500/10 text-red-500 mb-4\">
                <i class=\"ri-error-warning-line text-xl\"></i>
            </div>
            <h3 class=\"text-zinc-100 font-medium mb-2\">Widget Unavailable</h3>
            <p class=\"text-sm text-zinc-400\">The {$this->title} widget could not be loaded.</p>
        </div>";
    }
}
