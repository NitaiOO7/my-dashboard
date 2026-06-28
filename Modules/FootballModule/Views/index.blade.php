<x-dashboard-layout title="{{ $title }}">
    <section class="module-page">
        <div class="page-header">
            <div>
                <p class="eyebrow">football-data.org</p>
                <h1>All Football Matches</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Today's {{ $competition }} football matches with live, upcoming, finished, delayed, and abandoned status details.</p>
            </div>
            <a class="button-secondary" href="{{ $endpoint }}" target="_blank" rel="noopener">Open API</a>
        </div>

        <div class="dashboard-grid">
            <article class="metric-card span-3">
                <p>Total matches</p>
                <strong>{{ $summary['total'] }}</strong>
                <span>Today</span>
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
                    <h2>Football schedule and scores</h2>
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
                            <th>Competition</th>
                            <th>Match</th>
                            <th>Status</th>
                            <th>Score</th>
                            <th>Kickoff</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($matches as $match)
                            <tr>
                                <td>{{ $match['competition'] }}</td>
                                <td>
                                    <strong class="block text-slate-950 dark:text-white">{{ $match['home'] }} vs {{ $match['away'] }}</strong>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $match['home'] }} home fixture</span>
                                </td>
                                <td>
                                    <span class="sports-status sports-status-{{ str_replace('_', '-', $match['status']) }}">{{ str($match['status'])->replace('_', ' ')->headline() }}</span>
                                </td>
                                <td>
                                    @if ($match['score'] && $match['score']['home'] !== null && $match['score']['away'] !== null)
                                        <strong>{{ $match['score']['home'] }} - {{ $match['score']['away'] }}</strong>
                                    @else
                                        <span class="text-slate-500 dark:text-slate-400">Score unavailable</span>
                                    @endif
                                </td>
                                <td>{{ $match['utc_date'] ? \Illuminate\Support\Carbon::parse($match['utc_date'])->timezone(config('app.timezone'))->format('M j, g:i A') : 'TBA' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5">No football match returned by the API yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-dashboard-layout>
