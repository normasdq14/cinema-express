<?php

namespace App\Services\Widget;

use App\Services\Context\DashboardContext;
use App\Services\Permission\PermissionResolver;

class WidgetService
{
    protected PermissionResolver $permissionResolver;

    public function __construct()
    {
        $this->permissionResolver = new PermissionResolver();
    }

    /**
     * Executes the lifecycle of all widgets and returns the rendered HTML grouped by slot.
     */
    public function renderWidgets(WidgetRegistry $registry, DashboardContext $context): array
    {
        $renderedSlots = [];

        foreach ($registry->getWidgets() as $widget) {
            try {
                // 1. Initialize
                $widget->initialize($context);

                // 2. Authorize
                if (!$widget->authorize($context, $this->permissionResolver)) {
                    continue; // Skip rendering if hidden
                }

                // 3. Load Data
                $widget->load();

                // 4. Render
                $html = $widget->render();
                
                $slot = $widget->getSlot();
                if (!isset($renderedSlots[$slot])) {
                    $renderedSlots[$slot] = [];
                }
                
                $renderedSlots[$slot][] = $html;

            } catch (\Throwable $e) {
                // Handle Widget Failure gracefully
                $slot = $widget->getSlot();
                if (!isset($renderedSlots[$slot])) {
                    $renderedSlots[$slot] = [];
                }
                $renderedSlots[$slot][] = $widget->renderError($e);
            }
        }

        // Flatten slots by concatenating HTML
        $finalOutput = [];
        foreach ($renderedSlots as $slot => $htmlArray) {
            $finalOutput[$slot] = implode("\n", $htmlArray);
        }

        return $finalOutput;
    }
}
