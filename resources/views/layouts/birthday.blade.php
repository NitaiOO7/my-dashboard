@php
    $themeClass = 'theme-' . ($site->theme_preset ?? 'rose-gold-lavender');
    $musicUrl = $birthday->music_url;
    $navLinks = [
        ['label' => 'Home', 'route' => 'birthday.home', 'icon' => 'sparkles'],
        ['label' => 'Wishes', 'route' => 'birthday.wishes', 'icon' => 'mail-heart'],
        ['label' => 'Memories', 'route' => 'birthday.memories', 'icon' => 'images'],
        ['label' => 'Love Story', 'route' => 'birthday.love-story', 'icon' => 'heart-handshake'],
        ['label' => 'Surprise', 'route' => 'birthday.special-surprise', 'icon' => 'gift'],
        ['label' => 'Forever', 'route' => 'birthday.forever', 'icon' => 'heart'],
        ['label' => 'Date Plan', 'route' => 'birthday.date-planner', 'icon' => 'utensils'],
        ['label' => 'Finale', 'route' => 'birthday.final-surprise', 'icon' => 'stars'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $site->meta_description ?: 'A personalized romantic birthday surprise experience for ' . $birthday->girlfriend_name }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? $site->site_title ?? 'Happy Birthday, ' . $birthday->girlfriend_name . ' ❤️' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/birthday.css', 'resources/js/birthday.js'])
</head>
<body class="birthday-body {{ $themeClass }}">
    @if($site->enable_preloader)
        <div id="birthday-preloader" class="birthday-preloader" aria-hidden="true">
            <div class="preloader-heart mb-4">
                <i data-lucide="heart" class="size-7 fill-current"></i>
            </div>
            <p class="font-script text-2xl">For {{ $birthday->girlfriend_name }}...</p>
            <p class="mt-1 text-xs uppercase tracking-[0.25em] opacity-70">Opening Your Birthday Surprise</p>
        </div>
    @endif

    <div
        id="ambient-layer"
        class="ambient-layer"
        data-hearts="{{ $site->enable_floating_hearts ? '1' : '0' }}"
        data-sparkles="{{ $site->enable_sparkles ? '1' : '0' }}"
        aria-hidden="true"
    ></div>

    @if($site->enable_custom_cursor)
        <div id="romantic-cursor" class="romantic-cursor-ring hidden md:block" aria-hidden="true"></div>
    @endif

    <header class="sticky top-0 z-40 px-3 pt-3 sm:px-6">
        <nav class="romantic-glass mx-auto flex max-w-7xl items-center justify-between rounded-full px-4 py-2.5 sm:px-6" aria-label="Birthday surprise navigation">
            <a href="{{ route('birthday.home') }}" class="flex items-center gap-2.5">
                <span class="flex size-9 items-center justify-center rounded-full bg-gradient-to-br from-pink-500 via-purple-500 to-amber-300 text-white shadow-md shadow-pink-500/30">
                    <i data-lucide="heart" class="size-4 fill-current"></i>
                </span>
                <span class="font-serif-display text-base font-semibold tracking-tight sm:text-lg">
                    {{ $birthday->girlfriend_name }}<span class="text-pink-500"> ❤️</span>
                </span>
            </a>

            <div class="hidden items-center gap-1 lg:flex">
                @foreach($navLinks as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-medium transition {{ $active ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white shadow-md shadow-pink-500/25' : 'hover:bg-pink-500/10' }}"
                    >
                        <i data-lucide="{{ $item['icon'] }}" class="size-3.5"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                @if($site->music_enabled)
                    <button
                        type="button"
                        data-music-play
                        class="inline-flex items-center gap-1.5 rounded-full border border-pink-300/40 bg-white/50 px-3 py-1.5 text-xs font-semibold text-pink-700 transition hover:bg-pink-50 dark:text-pink-200"
                        aria-label="Play or pause romantic music"
                    >
                        <i data-lucide="music" data-icon-play class="size-3.5"></i>
                        <i data-lucide="pause" data-icon-pause class="hidden size-3.5"></i>
                        <span data-music-label class="hidden sm:inline">Play Music</span>
                    </button>
                @endif

                <a
                    href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
                    class="inline-flex size-9 items-center justify-center rounded-full border border-purple-300/30 bg-white/40 transition hover:border-pink-400"
                    title="{{ auth()->check() ? 'Admin Dashboard' : 'Admin Login' }}"
                    aria-label="Admin access"
                >
                    <i data-lucide="{{ auth()->check() ? 'sliders-horizontal' : 'lock' }}" class="size-4"></i>
                </a>

                <button
                    type="button"
                    data-mobile-nav-toggle
                    class="inline-flex size-9 items-center justify-center rounded-full border border-pink-300/40 bg-white/40 lg:hidden"
                    aria-label="Toggle navigation menu"
                >
                    <i data-lucide="menu" class="size-4"></i>
                </button>
            </div>
        </nav>

        <div data-mobile-nav-drawer class="romantic-glass mx-auto mt-2 hidden max-w-7xl rounded-3xl p-4 lg:hidden">
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                @foreach($navLinks as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center gap-2 rounded-2xl px-3 py-2.5 text-xs font-semibold transition {{ $active ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white' : 'hover:bg-pink-500/10' }}"
                    >
                        <i data-lucide="{{ $item['icon'] }}" class="size-4"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </header>

    <main class="relative z-10 min-h-[calc(100vh-140px)]">
        {{ $slot }}
    </main>

    @if($site->music_enabled)
        <audio id="romantic-audio-element" loop preload="none" data-music-url="{{ $musicUrl ?? '' }}">
            @if($musicUrl)
                <source src="{{ $musicUrl }}">
            @endif
        </audio>

        <div class="fixed bottom-4 right-4 z-40 flex items-center gap-2 rounded-full px-3.5 py-2 romantic-glass">
            <button
                type="button"
                data-music-play
                class="flex size-9 items-center justify-center rounded-full bg-gradient-to-br from-pink-500 to-purple-600 text-white shadow-md shadow-pink-500/30 transition hover:scale-105"
                aria-label="Toggle romantic background music"
            >
                <i data-lucide="play" data-icon-play class="size-4"></i>
                <i data-lucide="pause" data-icon-pause class="hidden size-4"></i>
            </button>
            <div class="hidden pr-1 sm:block">
                <p class="text-[11px] font-semibold leading-tight">{{ $birthday->music_title ?: 'Our Birthday Melody' }}</p>
                <p class="text-[10px] opacity-70" data-music-label>Play Music</p>
            </div>
            <button
                type="button"
                data-music-mute
                class="flex size-8 items-center justify-center rounded-full border border-pink-300/40 transition hover:bg-pink-500/10"
                aria-label="Mute music"
            >
                <i data-lucide="volume-2" data-icon-volume class="size-3.5"></i>
                <i data-lucide="volume-x" data-icon-muted class="hidden size-3.5"></i>
            </button>
        </div>
    @endif

    <footer class="relative z-10 px-4 pb-10 pt-12 text-center">
        <div class="romantic-glass mx-auto max-w-4xl rounded-3xl px-6 py-5">
            <p class="font-script text-2xl text-pink-600 dark:text-pink-300">
                Made with endless love for {{ $birthday->girlfriend_name }} ❤️
            </p>
            <p class="mt-1 text-xs opacity-75">
                Every chapter, memory, and wish crafted to make your birthday unforgettable.
            </p>
        </div>
    </footer>
</body>
</html>
