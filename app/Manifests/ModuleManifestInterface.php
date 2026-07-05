<?php

namespace App\Manifests;

interface ModuleManifestInterface
{
    public function getWorkspace(): array;
    public function getWidgets(): array;
    public function getPermissions(): array;
    public function getRoutes(): array;
    public function getMenus(): array;
    public function getNotifications(): array;
    public function getEvents(): array;
    public function getFeatureFlags(): array;
}
