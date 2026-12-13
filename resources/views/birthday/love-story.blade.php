<x-birthday-layout :birthday="$birthday" :site="$site" :pageTitle="$pageTitle">
    <section class="px-4 py-10 sm:px-6 lg:py-16">
        <div class="mx-auto max-w-5xl">
            <div class="mb-14 text-center" data-reveal>
                <p class="font-script text-3xl text-pink-600 dark:text-pink-300">Chapter By Chapter</p>
                <h1 class="font-serif-display mt-2 text-3xl font-bold sm:text-5xl">
                    <span class="romantic-gradient-text">Our Love Story Timeline ❤️</span>
                </h1>
                <p class="mt-3 text-sm opacity-80 sm:text-base">
                    Every milestone, every laugh, and every little step that brought us to your birthday today.
                </p>
            </div>

            <div class="relative">
                <div class="absolute bottom-0 left-5 top-0 w-0.5 bg-gradient-to-b from-pink-400 via-purple-400 to-amber-300 md:left-1/2 md:-translate-x-1/2" aria-hidden="true"></div>

                <div class="space-y-10">
                    @foreach($milestones as $index => $milestone)
                        @php $isEven = $index % 2 === 0; @endphp
                        <div class="relative pl-14 md:grid md:grid-cols-2 md:items-center md:gap-10 md:pl-0" data-reveal>
                            <div class="absolute left-1 top-6 z-10 flex size-9 items-center justify-center rounded-full bg-gradient-to-br from-pink-500 to-purple-600 text-white shadow-lg shadow-pink-500/35 md:left-1/2 md:-translate-x-1/2">
                                <i data-lucide="{{ $milestone->icon ?: 'heart' }}" class="size-4"></i>
                            </div>

                            <div class="{{ $isEven ? 'md:pr-10 md:text-right' : 'md:col-start-2 md:pl-10' }}">
                                <article class="romantic-glass romantic-card-hover overflow-hidden rounded-3xl p-6">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-pink-500/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-pink-600 dark:text-pink-300">
                                        {{ $milestone->milestone_date?->format('F j, Y') ?: ($milestone->date_label ?: 'Milestone ' . ($index + 1)) }}
                                    </span>

                                    <h2 class="font-serif-display mt-3 text-xl font-semibold sm:text-2xl">{{ $milestone->title }}</h2>
                                    <p class="mt-2 text-sm leading-relaxed opacity-85">{{ $milestone->caption }}</p>

                                    @if($milestone->photo_url)
                                        <div class="mt-4 overflow-hidden rounded-2xl">
                                            <img src="{{ $milestone->photo_url }}" alt="{{ $milestone->title }}" loading="lazy" class="h-56 w-full object-cover transition duration-700 hover:scale-105">
                                        </div>
                                    @endif
                                </article>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-14 text-center" data-reveal>
                <a href="{{ route('birthday.special-surprise') }}" class="btn-romantic">
                    <span>Open Your Special Surprise</span>
                    <i data-lucide="gift" class="size-4"></i>
                </a>
            </div>
        </div>
    </section>
</x-birthday-layout>
