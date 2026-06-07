<?php

namespace Modules\GitHubModule\Services;

class GitHubService
{
    public function data(): array
    {
        return [
            'title' => 'GitHub Stats',
            'description' => 'GitHub API integration surface for repositories, stars, forks, contribution heatmaps, coding analytics, filters, and repository search.',
            'cards' => [
                ['Repository sync', 'Fetch repos, languages, stars, forks, and pinned project data.'],
                ['Contribution heatmap', 'Render yearly contribution activity and coding rhythm.'],
                ['Project filters', 'Filter repositories by technology, status, and visibility.'],
            ],
        ];
    }
}
