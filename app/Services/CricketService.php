<?php

namespace App\Services;

use App\Exceptions\SportsApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CricketService
{
    private const CACHE_KEY = 'sports.cricket.current_matches';

    public function currentMatches(): Collection
    {
        return Cache::remember(self::CACHE_KEY, 60, function (): Collection {
            $apiKey = config('services.cricket.key');

            Log::info('Outgoing cricket API request', [
                'endpoint' => config('services.cricket.current_matches_url'),
            ]);

            try {
                $response = Http::timeout(10)
                    ->acceptJson()
                    ->get(config('services.cricket.current_matches_url'), [
                        'apikey' => $apiKey,
                    ]);
            } catch (ConnectionException $exception) {
                Log::warning('Cricket API connection failed', ['message' => $exception->getMessage()]);

                throw SportsApiException::connectionFailed();
            }

            if ($response->status() === 429 || Str::contains(Str::lower($response->json('reason', '')), ['limit', 'quota'])) {
                Log::warning('Cricket API rate limit reached', ['status' => $response->status()]);

                throw SportsApiException::rateLimited();
            }

            if ($response->failed() || $response->json('status') === 'failure') {
                Log::warning('Cricket API failure', [
                    'status' => $response->status(),
                    'reason' => $response->json('reason'),
                ]);

                throw SportsApiException::failed();
            }

            return collect($response->json('data', []))
                ->map(fn (array $match): array => $this->normalizeMatch($match))
                ->values();
        });
    }

    public function todayMatches(): Collection
    {
        $today = now(config('app.timezone'))->toDateString();

        return $this->currentMatches()
            ->filter(function (array $match) use ($today): bool {
                if (! $match['starts_at']) {
                    return true;
                }

                return $match['starts_at']->timezone(config('app.timezone'))->toDateString() === $today;
            })
            ->values();
    }

    public function matchesForTeam(string $country, string $gender): Collection
    {
        $country = Str::of($country)->replace('-', ' ')->lower()->toString();
        $gender = Str::lower($gender);

        return $this->currentMatches()
            ->filter(function (array $match) use ($country, $gender): bool {
                $teams = collect($match['teams'])->map(fn (string $team): string => Str::lower($team));
                $containsCountry = $teams->contains(fn (string $team): bool => Str::contains($team, $country));

                if (! $containsCountry) {
                    return false;
                }

                $isWomenMatch = $teams->contains(fn (string $team): bool => Str::contains($team, ['women', 'womens', 'women\'s']));

                return $gender === 'women' ? $isWomenMatch : ! $isWomenMatch;
            })
            ->values();
    }

    private function normalizeMatch(array $match): array
    {
        $teams = collect($match['teams'] ?? [])
            ->whenEmpty(fn (Collection $teams): Collection => collect([
                $match['teamInfo'][0]['name'] ?? null,
                $match['teamInfo'][1]['name'] ?? null,
            ]))
            ->filter()
            ->values()
            ->all();

        return [
            'id' => $match['id'] ?? null,
            'name' => $match['name'] ?? implode(' vs ', $teams),
            'teams' => $teams,
            'status_text' => $match['status'] ?? 'Upcoming',
            'status' => $this->normalizeStatus($match),
            'starts_at' => isset($match['dateTimeGMT']) ? rescue(fn () => Carbon::parse($match['dateTimeGMT'], 'UTC'), null, false) : null,
            'score' => collect($match['score'] ?? [])->map(fn (array $score): array => [
                'inning' => $score['inning'] ?? 'Score',
                'runs' => $score['r'] ?? null,
                'wickets' => $score['w'] ?? null,
                'overs' => $score['o'] ?? null,
            ])->values()->all(),
        ];
    }

    private function normalizeStatus(array $match): string
    {
        $status = Str::lower($match['status'] ?? '');

        if (($match['matchEnded'] ?? false) || Str::contains($status, ['won', 'draw', 'finished', 'complete'])) {
            return 'finished';
        }

        if (Str::contains($status, ['abandon'])) {
            return 'abandoned';
        }

        if (Str::contains($status, ['no result'])) {
            return 'no_result';
        }

        if (Str::contains($status, ['delay', 'stump', 'rain'])) {
            return 'delayed';
        }

        if (($match['matchStarted'] ?? false) || Str::contains($status, ['live', 'in progress'])) {
            return 'live';
        }

        return 'upcoming';
    }
}
