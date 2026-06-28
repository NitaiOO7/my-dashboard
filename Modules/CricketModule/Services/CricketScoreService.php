<?php

namespace Modules\CricketModule\Services;

use App\Exceptions\SportsApiException;
use App\Services\CricketService;
use Illuminate\Support\Collection;

class CricketScoreService
{
    public function __construct(private readonly CricketService $cricket)
    {
    }

    public function data(): array
    {
        try {
            $matches = $this->cricket->currentMatches();

            return [
                'title' => 'Live Cricket',
                'endpoint' => config('services.cricket.current_matches_url'),
                'matches' => $matches,
                'summary' => $this->summary($matches),
                'message' => 'Showing all cricket matches returned by CricAPI currentMatches.',
                'error' => null,
            ];
        } catch (SportsApiException $exception) {
            return [
                'title' => 'Live Cricket',
                'endpoint' => config('services.cricket.current_matches_url'),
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
