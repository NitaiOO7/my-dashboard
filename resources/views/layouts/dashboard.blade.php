<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Nitai Manna personal dashboard, portfolio, resume, productivity hub, and live cricket operating system.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Nitai OS Dashboard' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-950 antialiased dark:bg-[#0F172A] dark:text-[#F8FAFC]">
    @php
        $currentUser = auth()->user();
        $profileName = $profile['name'] ?? $currentUser?->name ?? 'Dashboard User';
        $profileEmail = $profile['email'] ?? $currentUser?->email ?? '';
        $profileAvatar = $profile['avatar'] ?? $currentUser?->avatar_path ?? 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=120&auto=format&fit=crop';
    @endphp
    <div class="dashboard-shell" x-data="dashboardShell()">
        <aside class="sidebar" :class="{ 'sidebar-open': sidebarOpen }">
            <div class="brand-row">
                <div class="brand-mark">N</div>
                <div>
                    <p class="brand-title">Nitai OS</p>
                    <p class="brand-subtitle">Personal command center</p>
                </div>
            </div>
            <nav class="nav-list" aria-label="Dashboard navigation">
                @php
                    $nav = [
                        ['Dashboard', route('dashboard'), 'layout-dashboard'],
                        ['Profile', route('modules.profile.index'), 'user'],
                        ['Resume', route('modules.resume.index'), 'file-text'],
                        ['Projects', route('modules.projects.index'), 'folder-kanban'],
                        ['Skills', route('modules.profile.index').'#skills', 'sparkles'],
                        ['Achievements', route('modules.achievements.index'), 'trophy'],
                        ['Experience', route('modules.linkedin.index').'#experience', 'briefcase'],
                        ['Education', route('modules.resume.index').'#education', 'graduation-cap'],
                        ['Social Links', route('modules.linkedin.index').'#social-links', 'share-2'],
                        ['AI Assistant', route('assistant.index'), 'bot'],
                        ['Live Cricket', route('modules.cricket.index'), 'radio'],
                        ['Analytics', route('modules.analytics.index'), 'chart-no-axes-combined'],
                        ['Settings', route('modules.settings.index'), 'settings'],
                    ];
                @endphp
                @foreach ($nav as [$label, $href, $icon])
                    <a class="nav-item {{ request()->fullUrlIs($href) || request()->url() === $href ? 'active' : '' }}" href="{{ $href }}">
                        <i data-lucide="{{ $icon }}"></i>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </nav>
        </aside>
        <div class="mobile-scrim" x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"></div>
        <main class="content-area">
            <header class="topbar">
                <button class="icon-button lg:hidden" type="button" @click="sidebarOpen = true" aria-label="Open sidebar">
                    <i data-lucide="menu"></i>
                </button>
                <label class="search-box">
                    <i data-lucide="search"></i>
                    <input type="search" placeholder="Search profile, projects, cricket, notes">
                </label>
                <div class="topbar-actions">
                    <a class="icon-button" href="{{ route('modules.projects.index') }}#add-project" aria-label="Add project"><i data-lucide="plus"></i></a>
                    <button class="icon-button" type="button" aria-label="Notifications"><i data-lucide="bell"></i></button>
                    <button class="icon-button" type="button" @click="toggleTheme()" aria-label="Toggle theme"><i data-lucide="sun-moon"></i></button>
                    <div class="profile-menu-wrap" @click.outside="profileMenuOpen = false">
                        <button class="profile-button" type="button" @click="profileMenuOpen = !profileMenuOpen" :aria-expanded="profileMenuOpen.toString()" aria-haspopup="menu">
                            <img src="{{ $profileAvatar }}" alt="Profile avatar">
                            <span>{{ $profileName }}</span>
                            <i data-lucide="chevron-down"></i>
                        </button>
                        <div class="profile-menu" x-show="profileMenuOpen" x-cloak x-transition.origin.top.right role="menu">
                            <div class="profile-menu-head">
                                <img src="{{ $profileAvatar }}" alt="Profile avatar">
                                <div>
                                    <strong>{{ $profileName }}</strong>
                                    <span>{{ $profileEmail }}</span>
                                </div>
                            </div>
                            <a class="profile-menu-item active" href="{{ route('modules.profile.index') }}" role="menuitem">
                                <i data-lucide="user"></i>
                                <span>Profile</span>
                            </a>
                            <a class="profile-menu-item" href="{{ route('modules.settings.index') }}" role="menuitem">
                                <i data-lucide="sliders-horizontal"></i>
                                <span>Preferences</span>
                            </a>
                            <a class="profile-menu-item" href="{{ route('modules.profile.index') }}#skills" role="menuitem">
                                <i data-lucide="layers"></i>
                                <span>Skills</span>
                            </a>
                            <a class="profile-menu-item" href="{{ route('password.edit') }}" role="menuitem">
                                <i data-lucide="key-round"></i>
                                <span>Reset Password</span>
                            </a>
                            <form class="profile-menu-logout" method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="profile-menu-item danger" type="submit" role="menuitem">
                                    <i data-lucide="log-out"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            {{ $slot }}
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</body>
</html>
