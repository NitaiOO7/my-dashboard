<x-birthday-layout :birthday="$birthday" :site="$site" :pageTitle="$pageTitle">
    @php
        $bgUrl = $birthday->final_background_url;
    @endphp

    <section class="relative flex min-h-[78vh] items-center justify-center overflow-hidden px-4 py-14 sm:px-6">
        @if($bgUrl)
            <div class="pointer-events-none absolute inset-0 -z-10">
                <img src="{{ $bgUrl }}" alt="{{ $birthday->girlfriend_name }}" class="h-full w-full object-cover opacity-30 blur-[2px]">
                <div class="absolute inset-0 bg-gradient-to-b from-purple-950/60 via-pink-900/45 to-purple-950/75"></div>
            </div>
        @endif

        <div class="romantic-glass mx-auto max-w-3xl rounded-[2.5rem] p-8 text-center sm:p-14" data-reveal>
            <div class="mx-auto mb-5 flex size-16 items-center justify-center rounded-full bg-gradient-to-br from-pink-500 via-purple-500 to-amber-300 text-white shadow-xl shadow-pink-500/35">
                <i data-lucide="heart" class="size-8 fill-current"></i>
            </div>

            <p class="font-script text-3xl text-pink-600 dark:text-pink-300">Forever Yours</p>
            <h1 class="font-serif-display mt-2 text-3xl font-bold sm:text-5xl">
                <span class="romantic-gradient-text">{{ $birthday->final_heading }}</span>
            </h1>

            <div class="mt-6 space-y-4 whitespace-pre-line text-base leading-8 opacity-90 sm:text-lg">
                {{ $birthday->final_message }}
            </div>

            <div class="mt-9 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('birthday.memories') }}" class="btn-romantic">
                    <span>Replay Our Memories ❤️</span>
                </a>

                <button type="button" data-celebrate-confetti class="btn-romantic-outline">
                    <i data-lucide="sparkles" class="size-4 text-pink-500"></i>
                    <span>Birthday Celebration</span>
                </button>

                @if($site->music_enabled)
                    <button type="button" data-music-play class="btn-romantic-outline">
                        <i data-lucide="play" data-icon-play class="size-4 text-pink-500"></i>
                        <i data-lucide="pause" data-icon-pause class="hidden size-4 text-pink-500"></i>
                        <span data-music-label>Play Music</span>
                    </button>
                @endif
            </div>
        </div>
    </section>
</x-birthday-layout>
