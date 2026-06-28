<x-dashboard-layout title="{{ $title }}">
    <section class="module-page">
        <div class="page-header">
            <div>
                <p class="eyebrow">CricAPI current matches</p>
                <h1>All Cricket Matches</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Live, upcoming, finished, delayed, abandoned, and no-result cricket matches from the configured free API.</p>
            </div>
            <a class="button-secondary" href="{{ $endpoint }}" target="_blank" rel="noopener">Open API</a>
        </div>

        <div class="dashboard-grid">
            <article class="metric-card span-3">
                <p>Total matches</p>
                <strong>{{ $summary['total'] }}</strong>
                <span>Current API response</span>
            </article>
            <article class="metric-card span-3">
                <p>Live</p>
                <strong>{{ $summary['live'] }}</strong>
                <span>In progress now</span>
            </article>
            <article class="metric-card span-3">
                <p>Upcoming</p>
                <strong>{{ $summary['upcoming'] }}</strong>
                <span>Scheduled matches</span>
            </article>
            <article class="metric-card span-3">
                <p>Finished</p>
                <strong>{{ $summary['finished'] }}</strong>
                <span>{{ $summary['other'] }} other statuses</span>
            </article>
        </div>

        <article class="live-match-card">
            <div class="card-title-row">
                <div>
                    <p class="eyebrow">Match Details</p>
                    <h2>Cricket schedule and scores</h2>
                </div>
                <span class="live-pill {{ $error ? 'is-muted' : '' }}">{{ $error ? 'OFFLINE' : 'LIVE DATA' }}</span>
            </div>
            <p class="match-note whitespace-pre-line">{{ $message }}</p>
        </article>

        <div class="module-table-card">
            <div class="module-table-scroll">
                <table class="module-table sports-table">
                    <thead>
                        <tr>
                            <th>Match</th>
                            <th>Status</th>
                            <th>Teams</th>
                            <th>Start</th>
                            <th>Score</th>
                            <th>API Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($matches as $match)
                            <tr>
                                <td>
                                    <strong class="block text-slate-950 dark:text-white">{{ $match['name'] }}</strong>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $match['id'] ?: 'No match id' }}</span>
                                </td>
                                <td>
                                    <span class="sports-status sports-status-{{ str_replace('_', '-', $match['status']) }}">{{ str($match['status'])->replace('_', ' ')->headline() }}</span>
                                </td>
                                <td>{{ collect($match['teams'])->join(' vs ') ?: 'Teams TBA' }}</td>
                                <td>{{ $match['starts_at'] ? $match['starts_at']->timezone(config('app.timezone'))->format('M j, g:i A') : 'TBA' }}</td>
                                <td>
                                    @forelse ($match['score'] as $score)
                                        <div class="score-stack">
                                            <strong>{{ $score['inning'] }}</strong>
                                            <span>{{ $score['runs'] ?? '0' }}/{{ $score['wickets'] ?? '0' }} @if($score['overs'] !== null) ({{ $score['overs'] }} ov) @endif</span>
                                        </div>
                                    @empty
                                        <span class="text-slate-500 dark:text-slate-400">Score unavailable</span>
                                    @endforelse
                                </td>
                                <td>{{ $match['status_text'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6">No cricket match returned by the API yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-dashboard-layout>
