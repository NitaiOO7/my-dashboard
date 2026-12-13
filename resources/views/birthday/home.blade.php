<x-birthday-layout :birthday="$birthday" :site="$site" :pageTitle="$pageTitle">
    @php
        $heroSrc = $birthday->hero_image_url ?? $featuredPhotos->first()?->image_url;
        $countdownIso = $birthday->birthday_date?->toIso8601String();
    @endphp

    <section class="relative px-4 pb-16 pt-8 sm:px-6 lg:pt-14">
        <div class="mx-auto grid max-w-7xl items-center gap-10 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-7" data-reveal>
                <div class="romantic-glass inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.2em]">
                    <i data-lucide="sparkles" class="size-3.5 text-pink-500"></i>
                    <span>A Magical Birthday Surprise</span>
                </div>

                <h1 class="font-serif-display glow-text text-4xl font-bold leading-[1.12] sm:text-5xl lg:text-6xl">
                    <span class="romantic-gradient-text">{{ $birthday->hero_heading }}</span>
                </h1>

                <p class="max-w-2xl text-base leading-relaxed opacity-85 sm:text-lg">
                    {{ $birthday->hero_subtitle }}
                </p>

                {{-- Countdown or Birthday Celebration Effect --}}
                <div
                    class="romantic-glass rounded-3xl p-5"
                    data-countdown-target="{{ $countdownIso ?? '' }}"
                >
                    <div data-countdown-grid class="{{ $countdownIso ? '' : 'hidden' }}">
                        <p class="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] opacity-75">
                            <i data-lucide="clock" class="size-3.5 text-pink-500"></i>
                            <span>Counting Every Moment To Your Celebration</span>
                        </p>
                        <div class="grid grid-cols-4 gap-3 text-center">
                            @foreach(['days' => 'Days', 'hours' => 'Hours', 'minutes' => 'Mins', 'seconds' => 'Secs'] as $unit => $label)
                                <div class="rounded-2xl bg-white/55 px-2 py-3 shadow-sm dark:bg-white/5">
                                    <span data-unit="{{ $unit }}" class="font-serif-display block text-2xl font-bold text-pink-600 sm:text-3xl dark:text-pink-300">00</span>
                                    <span class="mt-0.5 block text-[11px] font-medium uppercase tracking-wider opacity-70">{{ $label }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div data-birthday-celebration class="{{ $countdownIso ? 'hidden' : '' }} flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="font-script text-2xl text-pink-600 dark:text-pink-300">It's Celebration Time! 🎉✨</p>
                            <p class="text-xs opacity-80">Today belongs completely to you, {{ $birthday->nickname ?: $birthday->girlfriend_name }}.</p>
                        </div>
                        <button type="button" data-celebrate-confetti class="btn-romantic-outline text-xs">
                            <i data-lucide="party-popper" class="size-4 text-pink-500"></i>
                            <span>Launch Birthday Sparkles</span>
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('birthday.wishes') }}" class="btn-romantic">
                        <span>Open Your Special Surprise ❤️</span>
                        <i data-lucide="arrow-right" class="size-4"></i>
                    </a>

                    @if($site->music_enabled)
                        <button type="button" data-music-play class="btn-romantic-outline">
                            <i data-lucide="play" data-icon-play class="size-4 text-pink-500"></i>
                            <i data-lucide="pause" data-icon-pause class="hidden size-4 text-pink-500"></i>
                            <span data-music-label>Play Music</span>
                        </button>
                    @endif
                </div>
            </div>

            <div class="relative lg:col-span-5" data-reveal>
                <div class="absolute -inset-6 -z-10 rounded-full bg-gradient-to-tr from-pink-400/25 via-purple-400/25 to-amber-300/25 blur-3xl"></div>
                <x-birthday.photo-slot
                    :src="$heroSrc"
                    :alt="$birthday->girlfriend_name"
                    :caption="$birthday->girlfriend_name . ' ✨'"
                    placeholderTitle="{{ $birthday->girlfriend_name }}'s Portrait"
                    placeholderSubtitle="Upload her favorite photo in Admin → Settings → Hero Image to showcase it here."
                    class="mx-auto max-w-md rotate-1"
                />
            </div>
        </div>
    </section>

    <section class="px-4 py-10 sm:px-6">
        <div class="mx-auto max-w-7xl">
            <div class="mb-8 text-center" data-reveal>
                <p class="font-script text-3xl text-pink-600 dark:text-pink-300">Your Birthday Journey</p>
                <h2 class="font-serif-display mt-1 text-2xl font-semibold sm:text-3xl">Every Chapter Crafted For You</h2>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-reveal>
                @php
                    $chapters = [
                        ['route' => 'birthday.wishes', 'icon' => 'mail-heart', 'title' => 'Birthday Letter', 'desc' => 'Read the heartfelt words written especially for you today.'],
                        ['route' => 'birthday.memories', 'icon' => 'images', 'title' => 'Our Memories', 'desc' => 'Browse our favorite moments and candid photographs.'],
                        ['route' => 'birthday.love-story', 'icon' => 'heart-handshake', 'title' => 'Love Story', 'desc' => 'Walk through the milestones that brought us here.'],
                        ['route' => 'birthday.special-surprise', 'icon' => 'gift', 'title' => 'Special Surprise', 'desc' => 'Open your birthday gift box and answer one question.'],
                    ];
                @endphp
                @foreach($chapters as $chapter)
                    <a href="{{ route($chapter['route']) }}" class="romantic-glass romantic-card-hover group rounded-3xl p-6">
                        <div class="mb-4 flex size-12 items-center justify-center rounded-2xl bg-gradient-to-br from-pink-500/15 to-purple-500/20 text-pink-600 transition group-hover:scale-110 dark:text-pink-300">
                            <i data-lucide="{{ $chapter['icon'] }}" class="size-6"></i>
                        </div>
                        <h3 class="font-serif-display text-lg font-semibold">{{ $chapter['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed opacity-75">{{ $chapter['desc'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-birthday-layout>
