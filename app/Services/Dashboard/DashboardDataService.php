<?php

namespace App\Services\Dashboard;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;

class DashboardDataService
{
    public function payload(): array
    {
        $user = Auth::user();
        $profile = null;

        if (Schema::hasTable('profiles')) {
            $profile = DB::table('profiles')->where('user_id', $user?->id)->first()
                ?? DB::table('profiles')->whereNull('user_id')->first();
        }

        $projects = Schema::hasTable('projects')
            ? DB::table('projects')->where('user_id', $user?->id)->count()
            : 0;
        $achievements = Schema::hasTable('achievements')
            ? DB::table('achievements')->where('user_id', $user?->id)->latest()->limit(3)->get()
            : collect();

        return [
            'profile' => [
                'name' => $profile->name ?? $user?->name ?? 'Dashboard User',
                'designation' => $profile->designation ?? 'Full-stack Laravel Developer',
                'bio' => $profile->bio ?? 'Building polished web products, developer tools, and a personal operating system that keeps portfolio, productivity, cricket, and achievements in one place.',
                'location' => $profile->location ?? 'India',
                'email' => $profile->email ?? $user?->email ?? 'hello@example.com',
                'avatar' => $profile->avatar_path ?? $user?->avatar_path ?? 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=400&auto=format&fit=crop',
            ],
            'stats' => [
                ['label' => 'Projects', 'value' => (string) $projects, 'delta' => 'Managed in MySQL'],
                ['label' => 'Contributions', 'value' => '1.8k', 'delta' => '87 day streak'],
                ['label' => 'LinkedIn reach', 'value' => '12.4k', 'delta' => '+18%'],
                ['label' => 'Portfolio views', 'value' => '38k', 'delta' => '+2.1k month'],
            ],
            'widgets' => [
                ['name' => 'GitHub Stats', 'module' => 'GitHubModule', 'enabled' => true, 'size' => 'medium'],
                ['name' => 'Live Match Scores', 'module' => 'CricketModule', 'enabled' => true, 'size' => 'large'],
                ['name' => 'Achievement Timeline', 'module' => 'AchievementModule', 'enabled' => true, 'size' => 'medium'],
                ['name' => 'Resume Builder', 'module' => 'ResumeModule', 'enabled' => true, 'size' => 'small'],
                ['name' => 'Project Delivery', 'module' => 'ProjectModule', 'enabled' => true, 'size' => 'medium'],
                ['name' => 'Analytics', 'module' => 'AnalyticsModule', 'enabled' => true, 'size' => 'medium'],
            ],
            'activities' => [
                ['title' => 'Updated resume summary', 'time' => 'Today', 'type' => 'Resume'],
                ['title' => 'Published Laravel analytics dashboard', 'time' => 'Yesterday', 'type' => 'Project'],
                ['title' => 'Added AWS certificate', 'time' => '3 days ago', 'type' => 'Achievement'],
                ['title' => 'Synced GitHub repositories', 'time' => '5 days ago', 'type' => 'Integration'],
            ],
            'achievements' => $achievements->isNotEmpty()
                ? $achievements->map(fn (object $achievement) => [
                    'title' => $achievement->title,
                    'meta' => ucfirst($achievement->type),
                    'status' => $achievement->issuer ?: 'Saved',
                ])->all()
                : [
                    ['title' => 'Laravel Specialist', 'meta' => 'Certificate', 'status' => 'Verified'],
                    ['title' => 'Open-source Sprint', 'meta' => 'Milestone', 'status' => 'Completed'],
                    ['title' => 'Top Portfolio Launch', 'meta' => 'Award', 'status' => 'Featured'],
                ],
        ];
    }
}
