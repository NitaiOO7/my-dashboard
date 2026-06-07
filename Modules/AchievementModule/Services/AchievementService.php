<?php

namespace Modules\AchievementModule\Services;

class AchievementService
{
    public function data(): array
    {
        return [
            'title' => 'Achievement Tracker',
            'description' => 'Certificates, awards, milestones, badges, gallery views, and career timeline for public portfolio and private tracking.',
            'cards' => [
                ['Certificates', 'Store issuer, date, proof link, image, and verification status.'],
                ['Awards', 'Highlight recognitions with gallery and timeline views.'],
                ['Milestones', 'Track career progress, launches, streaks, and learning goals.'],
            ],
        ];
    }
}
