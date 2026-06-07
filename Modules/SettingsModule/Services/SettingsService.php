<?php

namespace Modules\SettingsModule\Services;

class SettingsService
{
    public function data(): array
    {
        return [
            'title' => 'Settings',
            'description' => 'Theme customization, privacy, SEO, social integrations, widget settings, layout preferences, and future module toggles.',
            'cards' => [
                ['Theme', 'Dark/light mode, accent colors, density, and typography preferences.'],
                ['Integrations', 'GitHub, LinkedIn, cricket API keys, weather, news, crypto, and stocks.'],
                ['Widget layout', 'Enable, disable, reorder, and size dashboard widgets.'],
            ],
        ];
    }
}
