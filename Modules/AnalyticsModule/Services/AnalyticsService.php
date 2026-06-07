<?php

namespace Modules\AnalyticsModule\Services;

class AnalyticsService
{
    public function data(): array
    {
        return [
            'title' => 'Analytics',
            'description' => 'Charts for GitHub activity, portfolio traffic, skill progress, project completion, visitor analytics, and coding activity.',
            'cards' => [
                ['Traffic dashboard', 'Visitor sessions, referrers, devices, and portfolio conversion metrics.'],
                ['Skill progress', 'Track learning progress and project completion over time.'],
                ['Coding analytics', 'Contribution rhythm, repository velocity, and stack distribution.'],
            ],
        ];
    }
}
