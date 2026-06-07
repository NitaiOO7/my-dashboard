<?php

namespace Modules\CricketModule\Services;

use Illuminate\Support\Facades\Http;

class CricketScoreService
{
    private const SERIES_INFO_ENDPOINT = 'https://api.cricapi.com/v1/series_info?apikey=c306fd8d-0746-40e6-83db-10b4d6911b23&id=87c62aac-bc3c-4738-ab93-19da0690488f';

    public function data(): array
    {
        $series = $this->seriesInfo();

        return [
            'title' => 'Live Cricket',
            'endpoint' => self::SERIES_INFO_ENDPOINT,
            'series' => $series,
        ];
    }

    private function seriesInfo(): array
    {
        try {
            $payload = Http::timeout(10)->acceptJson()->get(self::SERIES_INFO_ENDPOINT)->json();
            $data = $payload['data'] ?? [];
            $info = $data['info'] ?? $data;
            $matches = collect($data['matchList'] ?? $data['matches'] ?? [])->take(12)->values();

            return [
                'name' => $info['name'] ?? $info['series'] ?? 'Cricket Series',
                'status' => $payload['status'] ?? 'live',
                'start_date' => $info['startdate'] ?? $info['startDate'] ?? null,
                'end_date' => $info['enddate'] ?? $info['endDate'] ?? null,
                'matches_count' => $info['matches'] ?? $matches->count(),
                'odi' => $info['odi'] ?? null,
                't20' => $info['t20'] ?? null,
                'test' => $info['test'] ?? null,
                'matches' => $matches->all(),
                'message' => $payload['reason'] ?? null,
            ];
        } catch (\Throwable $exception) {
            return [
                'name' => 'Cricket Series',
                'status' => 'offline',
                'start_date' => null,
                'end_date' => null,
                'matches_count' => 0,
                'odi' => null,
                't20' => null,
                'test' => null,
                'matches' => [],
                'message' => 'CricAPI data could not be loaded right now.',
            ];
        }
    }
}
