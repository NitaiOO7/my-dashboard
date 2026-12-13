<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Birthday Surprise Admin' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-rose-50 via-white to-purple-50 text-slate-900 antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[270px_1fr]">
        <aside class="border-b border-rose-200/70 bg-white/85 p-5 backdrop-blur-xl lg:sticky lg:top-0 lg:h-screen lg:border-b-0 lg:border-r">
            <div class="mb-7 flex items-center gap-3">
                <div class="flex size-11 items-center justify-center rounded-2xl bg-gradient-to-br from-pink-500 to-purple-600 text-white shadow-lg shadow-pink-500/25">
                    <i data-lucide="heart" class="size-5 fill-current"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-950">Pallabi Surprise</p>
                    <p class="text-xs text-slate-500">Admin Studio</p>
                </div>
            </div>

            <nav class="space-y-1.5" aria-label="Admin navigation">
                @php
                    $adminNav = [
                        ['Overview', 'admin.dashboard', 'layout-dashboard'],
                        ['Gallery & Memories', 'admin.gallery', 'images'],
                        ['Messages & Story', 'admin.messages', 'mail-heart'],
                        ['Settings & Media', 'admin.settings', 'sliders-horizontal'],
                    ];
                @endphp
                @foreach($adminNav as [$label, $routeName, $icon])
                    @php $active = request()->routeIs($routeName); @endphp
                    <a
                        href="{{ route($routeName) }}"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ $active ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white shadow-md shadow-pink-500/20' : 'text-slate-600 hover:bg-rose-50 hover:text-pink-700' }}"
                    >
                        <i data-lucide="{{ $icon }}" class="size-4"></i>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach

                <div class="my-4 border-t border-rose-100 pt-4 space-y-1.5">
                    <a href="{{ route('birthday.home') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-purple-50 hover:text-purple-700">
                        <i data-lucide="external-link" class="size-4"></i>
                        <span>Preview Live Site</span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        <i data-lucide="briefcase" class="size-4"></i>
                        <span>Personal Dashboard</span>
                    </a>
                </div>
            </nav>

            <div class="mt-6 border-t border-rose-100 pt-4">
                <p class="truncate text-xs font-semibold text-slate-700">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                        <i data-lucide="log-out" class="size-3.5"></i>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="min-w-0 p-4 sm:p-6 lg:p-8">
            @if(session('status'))
                <div class="mb-6 flex items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                    <i data-lucide="check-circle-2" class="size-4"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-semibold">Please fix the following:</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>
</body>
</html>
