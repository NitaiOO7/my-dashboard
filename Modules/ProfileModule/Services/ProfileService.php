<?php

namespace Modules\ProfileModule\Services;

class ProfileService
{
    public function data(): array
    {
        return [
            'title' => 'Profile Manager',
            'description' => 'Inline-edit ready profile, skills, contact details, profile image, cover banner, and personal summary.',
            'cards' => [
                ['Profile identity', 'Name, designation, bio, location, and public SEO summary.'],
                ['Skills matrix', 'Group technical, soft, and domain skills with progress levels.'],
                ['Media uploads', 'Profile image and cover banner placeholders for drag-and-drop upload/crop flows.'],
            ],
        ];
    }
}
