<x-dashboard-layout :profile="$profile" title="Nitai OS Dashboard">
    <section class="page-header">
        <div>
            <p class="eyebrow">Personal operating system</p>
            <h1>Developer portfolio, productivity hub, and live cricket dashboard.</h1>
        </div>
        <div class="header-actions">
            <a class="button-secondary" href="{{ route('modules.resume.index') }}">Resume Builder</a>
            <a class="button-primary" href="/storage/nitai-cv.pdf">Download CV</a>
        </div>
    </section>

    <section class="dashboard-grid">
        <article class="profile-card span-5">
            <div class="profile-cover"></div>
            <div class="profile-body">
                <img src="{{ $profile['avatar'] }}" alt="{{ $profile['name'] }}">
                <div>
                    <p class="eyebrow">{{ $profile['location'] }}</p>
                    <h2>{{ $profile['name'] }}</h2>
                    <p>{{ $profile['designation'] }}</p>
                </div>
            </div>
            <p class="profile-bio">{{ $profile['bio'] }}</p>
            <div class="chip-row">
                <span>Laravel 12</span>
                <span>Vue/Inertia ready</span>
                <span>MySQL</span>
                <span>Cricket APIs</span>
            </div>
        </article>

        <article class="live-match-card span-7">
            <div class="card-title-row">
                <div>
                    <p class="eyebrow">Live Cricket</p>
                    <h2>India vs Australia</h2>
                </div>
                <span class="live-pill">LIVE</span>
            </div>
            <div class="score-row">
                <div>
                    <p>IND</p>
                    <strong>186/4</strong>
                    <span>18.2 overs</span>
                </div>
                <div>
                    <p>AUS</p>
                    <strong>Need 25</strong>
                    <span>12 balls remaining</span>
                </div>
            </div>
            <div class="progress-track"><span style="width: 78%"></span></div>
            <p class="match-note">Auto-refresh architecture prepared for Laravel Echo, Pusher, and external cricket APIs.</p>
        </article>

        @foreach ($stats as $stat)
            <article class="metric-card span-3">
                <p>{{ $stat['label'] }}</p>
                <strong>{{ $stat['value'] }}</strong>
                <span>{{ $stat['delta'] }}</span>
            </article>
        @endforeach

        <article class="chart-card span-8">
            <div class="card-title-row">
                <div>
                    <p class="eyebrow">Analytics</p>
                    <h2>Activity and portfolio traffic</h2>
                </div>
                <a href="{{ route('modules.analytics.index') }}">Open analytics</a>
            </div>
            <div id="activityChart" class="chart"></div>
        </article>

        <article class="widget-card span-4">
            <div class="card-title-row">
                <div>
                    <p class="eyebrow">Widget system</p>
                    <h2>Modules</h2>
                </div>
                <i data-lucide="grip"></i>
            </div>
            <div class="widget-list">
                @foreach ($widgets as $widget)
                    <div class="widget-row" draggable="true">
                        <span>{{ $widget['name'] }}</span>
                        <small>{{ $widget['module'] }}</small>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="timeline-card span-6">
            <div class="card-title-row">
                <div>
                    <p class="eyebrow">Recent activity</p>
                    <h2>Latest updates</h2>
                </div>
            </div>
            <div class="timeline">
                @foreach ($activities as $activity)
                    <div>
                        <span></span>
                        <p>{{ $activity['title'] }}</p>
                        <small>{{ $activity['type'] }} · {{ $activity['time'] }}</small>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="achievement-card span-6">
            <div class="card-title-row">
                <div>
                    <p class="eyebrow">Achievements</p>
                    <h2>Badges and milestones</h2>
                </div>
                <a href="{{ route('modules.achievements.index') }}">View all</a>
            </div>
            <div class="achievement-grid">
                @foreach ($achievements as $achievement)
                    <div>
                        <i data-lucide="badge-check"></i>
                        <strong>{{ $achievement['title'] }}</strong>
                        <small>{{ $achievement['meta'] }} · {{ $achievement['status'] }}</small>
                    </div>
                @endforeach
            </div>
        </article>
    </section>
</x-dashboard-layout>
