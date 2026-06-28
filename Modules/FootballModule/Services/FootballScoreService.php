<?php

namespace Modules\FootballModule\Services;

use App\Exceptions\SportsApiException;
use App\Services\FootballService;
use Illuminate\Support\Collection;

class FootballScoreService
{
    public function __construct(private readonly FootballService $football)
    {
    }

    public function data(): array
    {
        try {
            $matches = $this->football->todayMatches();

            return [
                'title' => 'Live Football',
                'endpoint' => rtrim(config('services.football.base_url'), '/').'/competitions/'.config('services.football.competition').'/matches',
                'competition' => config('services.football.competition'),
                'matches' => $matches,
                'summary' => $this->summary($matches),
                'message' => 'Showing today\'s football matches from football-data.org.',
                'error' => null,
            ];
        } catch (SportsApiException $exception) {
            return [
                'title' => 'Live Football',
                'endpoint' => rtrim(config('services.football.base_url'), '/').'/competitions/'.config('services.football.competition').'/matches',
                'competition' => config('services.football.competition'),
                'matches' => collect(),
                'summary' => $this->summary(collect()),
                'message' => $exception->userMessage(),
                'error' => $exception->getMessage(),
            ];
        }
    }

    private function summary(Collection $matches): array
    {
        return [
            'total' => $matches->count(),
            'live' => $matches->where('status', 'live')->count(),
            'upcoming' => $matches->where('status', 'upcoming')->count(),
            'finished' => $matches->where('status', 'finished')->count(),
            'other' => $matches->whereNotIn('status', ['live', 'upcoming', 'finished'])->count(),
        ];
    }
}
