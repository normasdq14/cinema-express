<?php

namespace App\Services\Layout;

class LayoutEngine
{
    public const LAYOUT_GRID_3_COL = 'grid_3_col';
    public const LAYOUT_COMPACT = 'compact';

    public function render(string $layoutType, array $renderedSlots): string
    {
        $viewFile = 'admin/layouts/dashboard/' . $layoutType;
        
        // If view doesn't exist, fallback to a default layout
        if (!is_file(APPPATH . 'Views/' . $viewFile . '.php')) {
            $viewFile = 'admin/layouts/dashboard/default';
        }

        return view($viewFile, ['slots' => $renderedSlots]);
    }
}
