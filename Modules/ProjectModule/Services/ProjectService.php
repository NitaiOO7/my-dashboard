<?php

namespace Modules\ProjectModule\Services;

class ProjectService
{
    public function data(): array
    {
        return [
            'title' => 'Project Showcase',
            'description' => 'Portfolio project cards with image, tech stack, description, GitHub link, live demo link, status, hover states, and technology filters.',
            'cards' => [
                ['Project cards', 'Modern project gallery with status, links, and rich metadata.'],
                ['Technology filters', 'Filter by Laravel, Vue, React, APIs, MySQL, or deployment stack.'],
                ['Delivery analytics', 'Track completion, milestones, and case-study readiness.'],
            ],
        ];
    }
}
