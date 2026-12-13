<x-birthday-layout :birthday="$birthday" :site="$site" :pageTitle="$pageTitle">
    @php
        $letterText = collect([
            $primaryWish?->salutation,
            $primaryWish?->body,
            $primaryWish?->closing,
        ])->filter()->implode("\n\n");

        $sidePhoto = $primaryWish?->photo_url ?? $birthday->couple_image_url ?? $birthday->hero_image_url ?? $featuredPhotos->first()?->image_url;
    @endphp

    <section class="px-4 py-10 sm:px-6 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="mb-10 text-center" data-reveal>
                <p class="font-script text-3xl text-pink-600 dark:text-pink-300">Straight From My Heart</p>
                <h1 class="font-serif-display mt-2 text-3xl font-bold sm:text-5xl">
                    <span class="romantic-gradient-text">{{ $primaryWish?->title ?: 'Happy Birthday, ' . $birthday->girlfriend_name }}</span>
                </h1>
            </div>

            <div class="grid items-start gap-8 lg:grid-cols-12">
                <div class="romantic-glass rounded-[2rem] p-6 sm:p-10 lg:col-span-7" data-reveal>
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-pink-300/30 pb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="flex size-10 items-center justify-center rounded-full bg-pink-500/15 text-pink-600 dark:text-pink-300">
                                <i data-lucide="feather" class="size-5"></i>
                            </span>
                            <span class="text-xs font-semibold uppercase tracking-[0.2em] opacity-75">Personal Birthday Letter</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" data-typewriter-skip class="rounded-full border border-pink-300/40 px-3 py-1 text-xs font-medium transition hover:bg-pink-500/10">
                                Show Full Letter
                            </button>
                            <button type="button" data-typewriter-replay class="rounded-full border border-purple-300/40 px-3 py-1 text-xs font-medium transition hover:bg-purple-500/10">
                                Replay
                            </button>
                        </div>
                    </div>

                    <div data-typewriter="{{ $letterText }}" class="min-h-[260px]">
                        <p class="whitespace-pre-line text-base leading-8 sm:text-lg sm:leading-9">
                            <span data-typewriter-output></span><span class="typing-caret" aria-hidden="true"></span>
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-4 pt-4">
                        <a href="{{ route('birthday.memories') }}" class="btn-romantic">
                            <span>One More Surprise</span>
                            <i data-lucide="sparkles" class="size-4"></i>
                        </a>
                        <a href="{{ route('birthday.special-surprise') }}" class="btn-romantic-outline">
                            <i data-lucide="gift" class="size-4 text-pink-500"></i>
                            <span>Skip To Gift Box</span>
                        </a>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-5" data-reveal>
                    <x-birthday.photo-slot
                        :src="$sidePhoto"
                        :alt="$birthday->girlfriend_name"
                        :caption="'My Forever Favorite Smile ❤️'"
                        placeholderTitle="Couple or Birthday Photo"
                        placeholderSubtitle="Upload a couple photo in Admin → Settings or attach one to this wish."
                    />

                    @if($romanticNotes->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($romanticNotes as $note)
                                <article class="romantic-glass romantic-card-hover rounded-3xl p-5">
                                    <p class="font-script text-2xl text-pink-600 dark:text-pink-300">{{ $note->title }}</p>
                                    <p class="mt-2 text-sm leading-relaxed opacity-85">{{ $note->body }}</p>
                                    @if($note->closing)
                                        <p class="mt-3 text-xs font-semibold opacity-70">{{ $note->closing }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-birthday-layout>
