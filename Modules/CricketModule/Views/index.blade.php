<x-dashboard-layout title="{{ $title }}">
    <section class="module-page">
        <div class="page-header">
            <div>
                <p class="eyebrow">CricAPI series info</p>
                <h1>{{ $series['name'] }}</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Live cricket view powered by the configured series_info endpoint.</p>
            </div>
            <a class="button-secondary" href="{{ $endpoint }}" target="_blank" rel="noopener">Open API</a>
        </div>

        <div class="dashboard-grid">
            <article class="live-match-card span-8">
                <div class="card-title-row">
                    <div>
                        <p class="eyebrow">Series Overview</p>
                        <h2>{{ $series['name'] }}</h2>
                    </div>
                    <span class="live-pill">{{ strtoupper($series['status']) }}</span>
                </div>
                <div class="score-row">
                    <div>
                        <p>DATES</p>
                        <strong>{{ $series['start_date'] ?: 'TBA' }}</strong>
                        <span>to {{ $series['end_date'] ?: 'TBA' }}</span>
                    </div>
                    <div>
                        <p>MATCHES</p>
                        <strong>{{ $series['matches_count'] }}</strong>
                        <span>{{ collect([$series['test'] ? $series['test'].' Test' : null, $series['odi'] ? $series['odi'].' ODI' : null, $series['t20'] ? $series['t20'].' T20' : null])->filter()->join(' | ') ?: 'Schedule from API' }}</span>
                    </div>
                </div>
                <div class="progress-track"><span style="width: {{ $series['matches_count'] ? '70' : '12' }}%"></span></div>
                <p class="match-note">{{ $series['message'] ?: 'Refresh this page to pull the latest series data from CricAPI.' }}</p>
            </article>

            <article class="metric-card span-4">
                <p>Source</p>
                <strong>CricAPI</strong>
                <span>series_info endpoint</span>
            </article>
        </div>

        <div class="module-table-card mt-4">
            <div class="module-table-scroll">
                <table class="module-table">
                    <thead>
                        <tr>
                            <th>Match</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Venue</th>
                            <th>Teams</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($series['matches'] as $match)
                            <tr>
                                <td class="font-semibold text-slate-900 dark:text-white">{{ $match['name'] ?? $match['matchType'] ?? 'Match' }}</td>
                                <td>{{ $match['status'] ?? 'Scheduled' }}</td>
                                <td>{{ $match['date'] ?? $match['dateTimeGMT'] ?? 'TBA' }}</td>
                                <td>{{ $match['venue'] ?? '—' }}</td>
                                <td>{{ collect($match['teams'] ?? [])->join(' vs ') ?: (($match['teamInfo'][0]['name'] ?? 'Team A').' vs '.($match['teamInfo'][1]['name'] ?? 'Team B')) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5">No match list returned by the API yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-dashboard-layout>
