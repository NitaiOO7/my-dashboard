<?php

namespace App\Services\Dashboard;

class WidgetRegistry
{
    public function modules(): array
    {
        return collect(config('dashboard.modules', []))
            ->map(fn (array $module) => array_merge(['enabled' => true], $module))
            ->values()
            ->all();
    }
}
