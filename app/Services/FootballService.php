<?php

namespace App\Services;

use App\Exceptions\SportsApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FootballService
{
    private const CACHE_KEY = 'sports.football.pl.today';

    public function todayMatches(): Collection
    {
        return Cache::remember(self::CACHE_KEY, 60, function (): Collection {
            $today = now(config('app.timezone'))->toDateString();
            $url = sprintf(
                '%s/competitions/%s/matches',
                rtrim(config('services.football.base_url'), '/'),
                config('services.football.competition')
            );

            Log::info('Outgoing football API request', [
                'endpoint' => $url,
                'competition' => config('services.football.competition'),
                'date' => $today,
            ]);

            try {
                $response = Http::timeout(10)
                    ->acceptJson()
                    ->withHeaders(['X-Auth-Token' => config('services.football.key')])
                    ->get($url, [
                        'dateFrom' => $today,
                        'dateTo' => $today,
                    ]);
            } catch (ConnectionException $exception) {
                Log::warning('Football API connection failed', ['message' => $exception->getMessage()]);

                throw SportsApiException::connectionFailed();
            }

            if ($response->status() === 429) {
                Log::warning('Football API rate limit reached');

                throw SportsApiException::rateLimited();
            }

            if ($response->failed()) {
                Log::warning('Football API failure', [
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 500),
                ]);

                throw SportsApiException::failed();
            }

            return collect($response->json('matches', []))
                ->map(fn (array $match): array => $this->normalizeMatch($match))
                ->values();
        });
    }

    public function matchesByStatus(string $status): Collection
    {
        return $this->todayMatches()
            ->filter(fn (array $match): bool => $match['status'] === $status)
            ->values();
    }

    private function normalizeMatch(array $match): array
    {
        return [
            'competition' => $match['competition']['name'] ?? 'Premier League',
            'home' => $match['homeTeam']['name'] ?? 'Home',
            'away' => $match['awayTeam']['name'] ?? 'Away',
            'status' => $this->normalizeStatus($match['status'] ?? ''),
            'score' => $match['score']['fullTime'] ?? null,
            'utc_date' => $match['utcDate'] ?? null,
        ];
    }

    private function normalizeStatus(string $status): string
    {
        return match (Str::upper($status)) {
            'LIVE', 'IN_PLAY', 'PAUSED' => 'live',
            'FINISHED' => 'finished',
            'POSTPONED', 'SUSPENDED' => 'delayed',
            'CANCELLED' => 'abandoned',
            default => 'upcoming',
        };
    }
}
