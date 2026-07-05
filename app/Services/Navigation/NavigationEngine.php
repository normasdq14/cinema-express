<?php

namespace App\Services\Navigation;

use App\Services\Context\DashboardContext;

class NavigationEngine
{
    /**
     * Future implementation will scan all Manifests and build the navigation tree dynamically.
     * Currently returns an empty array to be populated by the Manifest system.
     */
    public function buildSidebar(DashboardContext $context): array
    {
        $menus = [];
        
        // Pseudo code for future manifest scanning:
        // foreach ($manifests as $manifest) {
        //     $menus = array_merge($menus, $manifest->getMenus());
        // }
        // filter by PermissionResolver...
        
        return $menus;
    }
}
