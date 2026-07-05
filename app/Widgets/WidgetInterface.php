<?php

namespace App\Widgets;

use App\Services\Context\DashboardContext;

interface WidgetInterface
{
    // Metadata getters
    public function getId(): string;
    public function getOrder(): int;
    public function getSlot(): string;

    // Lifecycle methods
    public function initialize(DashboardContext $context): void;
    public function authorize(DashboardContext $context, \App\Services\Permission\PermissionResolver $permissionResolver): bool;
    public function load(): void;
    public function render(): string;
    
    // Failure handling
    public function renderError(\Throwable $e): string;
}
