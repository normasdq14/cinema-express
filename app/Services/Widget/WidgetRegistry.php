<?php

namespace App\Services\Widget;

use App\Widgets\WidgetInterface;

class WidgetRegistry
{
    protected array $widgets = [];

    public function register(WidgetInterface $widget)
    {
        $this->widgets[$widget->getId()] = $widget;
    }

    public function getWidgets(): array
    {
        // Sort by order metadata before returning
        usort($this->widgets, function($a, $b) {
            return $a->getOrder() <=> $b->getOrder();
        });
        
        return $this->widgets;
    }
}
