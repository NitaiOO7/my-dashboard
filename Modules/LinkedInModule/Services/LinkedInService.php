<?php

namespace Modules\LinkedInModule\Services;

class LinkedInService
{
    public function data(): array
    {
        return [
            'title' => 'LinkedIn Stats',
            'description' => 'Professional profile preview for experience, recommendations, skills, connections, and social reach.',
            'cards' => [
                ['Experience timeline', 'Curated work history with role highlights and measurable outcomes.'],
                ['Recommendations', 'Store and display testimonials from colleagues and clients.'],
                ['Social presence', 'Track profile views, connections, and featured posts.'],
            ],
        ];
    }
}
