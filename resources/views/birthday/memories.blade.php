<x-birthday-layout :birthday="$birthday" :site="$site" :pageTitle="$pageTitle">
    <section class="px-4 py-10 sm:px-6 lg:py-16">
        <div class="mx-auto max-w-7xl">
            <div class="mx-auto mb-10 max-w-3xl text-center" data-reveal>
                <p class="font-script text-3xl text-pink-600 dark:text-pink-300">Captured Moments</p>
                <h1 class="font-serif-display mt-2 text-3xl font-bold sm:text-5xl">
                    <span class="romantic-gradient-text">Every Picture Has a Story, Every Memory Has You ❤️</span>
                </h1>
                <p class="mt-3 text-sm opacity-80 sm:text-base">
                    Real moments, genuine smiles, and memories I never want to stop making with you.
                </p>
            </div>

            <div class="mb-8 flex flex-wrap items-center justify-center gap-2.5" data-reveal>
                <button type="button" data-gallery-filter="all" class="btn-romantic is-active-filter text-xs">All Memories</button>
                <button type="button" data-gallery-filter="solo" class="btn-romantic-outline text-xs">{{ $birthday->girlfriend_name }}'s Solo</button>
                <button type="button" data-gallery-filter="couple" class="btn-romantic-outline text-xs">Us Together</button>
                <button type="button" data-gallery-filter="special" class="btn-romantic-outline text-xs">Special Moments</button>
            </div>

            @if($images->isEmpty())
                <div class="romantic-glass mx-auto max-w-2xl rounded-[2rem] p-10 text-center" data-reveal>
                    <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-full bg-pink-500/15 text-pink-500">
                        <i data-lucide="image-plus" class="size-8"></i>
                    </div>
                    <h2 class="font-serif-display text-2xl font-semibold">Our Real Photo Album Awaits</h2>
                    <p class="mt-2 text-sm leading-relaxed opacity-80">
                        No placeholder or fake photos are shown here. Upload real photographs of {{ $birthday->girlfriend_name }} and both of you together from the Admin Gallery Manager.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ auth()->check() ? route('admin.gallery') : route('login') }}" class="btn-romantic text-xs">
                            <i data-lucide="upload" class="size-4"></i>
                            <span>Upload Real Photos</span>
                        </a>
                        <a href="{{ route('birthday.love-story') }}" class="btn-romantic-outline text-xs">
                            <span>Continue To Our Love Story</span>
                            <i data-lucide="arrow-right" class="size-4"></i>
                        </a>
                    </div>
                </div>
            @else
                <div class="masonry-grid" data-reveal>
                    @foreach($images as $image)
                        @php
                            $dateText = $image->taken_on?->format('F j, Y') ?? $image->memory?->date_label ?? '';
                            $descText = $image->memory_description ?: ($image->memory?->caption ?? '');
                        @endphp
                        <article
                            data-gallery-item
                            data-category="{{ $image->category }}"
                            class="masonry-item romantic-glass romantic-card-hover group overflow-hidden rounded-3xl p-3"
                        >
                            <button
                                type="button"
                                data-lightbox-trigger
                                data-src="{{ $image->image_url }}"
                                data-title="{{ $image->title }}"
                                data-caption="{{ $image->caption }}"
                                data-date="{{ $dateText }}"
                                data-desc="{{ $descText }}"
                                class="block w-full text-left"
                            >
                                <div class="relative overflow-hidden rounded-2xl">
                                    <img
                                        src="{{ $image->image_url }}"
                                        alt="{{ $image->title }}"
                                        loading="lazy"
                                        class="w-full object-cover transition duration-700 group-hover:scale-105"
                                    >
                                    <div class="pointer-events-none absolute inset-0 flex items-end bg-gradient-to-t from-purple-950/70 via-transparent to-transparent p-4 opacity-0 transition duration-300 group-hover:opacity-100">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-xs font-medium text-white backdrop-blur-md">
                                            <i data-lucide="expand" class="size-3.5"></i>
                                            <span>Open Memory</span>
                                        </span>
                                    </div>
                                </div>

                                <div class="px-2 pb-1 pt-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="font-serif-display text-base font-semibold">{{ $image->title }}</h3>
                                        <span class="rounded-full bg-pink-500/10 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-pink-600 dark:text-pink-300">
                                            {{ $image->category }}
                                        </span>
                                    </div>
                                    @if($image->caption)
                                        <p class="mt-1 text-xs leading-relaxed opacity-80">{{ $image->caption }}</p>
                                    @endif
                                    @if($dateText)
                                        <p class="mt-2 flex items-center gap-1 text-[11px] opacity-65">
                                            <i data-lucide="calendar-heart" class="size-3.5 text-pink-500"></i>
                                            <span>{{ $dateText }}</span>
                                        </p>
                                    @endif
                                </div>
                            </button>
                        </article>
                    @endforeach
                </div>
            @endif

            @if($memories->isNotEmpty())
                <div class="mt-14" data-reveal>
                    <h2 class="font-serif-display mb-6 text-center text-2xl font-semibold">Saved Memory Chapters</h2>
                    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($memories as $memory)
                            <div class="romantic-glass romantic-card-hover overflow-hidden rounded-3xl p-4">
                                @if($memory->cover_image_url)
                                    <img src="{{ $memory->cover_image_url }}" alt="{{ $memory->title }}" loading="lazy" class="mb-4 h-48 w-full rounded-2xl object-cover">
                                @endif
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-pink-600 dark:text-pink-300">
                                    {{ $memory->date_label ?: ($memory->memory_date?->format('M d, Y') ?? 'Special Chapter') }}
                                </p>
                                <h3 class="font-serif-display mt-1 text-lg font-semibold">{{ $memory->title }}</h3>
                                @if($memory->caption)
                                    <p class="mt-1.5 text-xs leading-relaxed opacity-80">{{ $memory->caption }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-12 text-center" data-reveal>
                <a href="{{ route('birthday.love-story') }}" class="btn-romantic">
                    <span>Read Our Love Story Timeline</span>
                    <i data-lucide="arrow-right" class="size-4"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- Lightbox Modal --}}
    <div id="gallery-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-purple-950/85 p-4 backdrop-blur-md flex" role="dialog" aria-modal="true" aria-label="Memory photograph lightbox">
        <div class="romantic-glass relative max-h-[92vh] w-full max-w-4xl overflow-y-auto rounded-[2rem] p-4 sm:p-6">
            <button type="button" data-lightbox-close class="absolute right-4 top-4 z-10 flex size-10 items-center justify-center rounded-full bg-white/80 text-purple-950 shadow-md transition hover:scale-105" aria-label="Close lightbox">
                <i data-lucide="x" class="size-5"></i>
            </button>

            <div class="grid items-center gap-6 md:grid-cols-12">
                <div class="md:col-span-7">
                    <img data-lightbox-img src="" alt="" class="max-h-[70vh] w-full rounded-2xl object-contain bg-black/10">
                </div>
                <div class="space-y-3 md:col-span-5">
                    <p data-lightbox-date class="text-xs font-semibold uppercase tracking-[0.2em] text-pink-600 dark:text-pink-300"></p>
                    <h3 data-lightbox-title class="font-serif-display text-2xl font-bold"></h3>
                    <p data-lightbox-caption class="text-sm font-medium opacity-90"></p>
                    <p data-lightbox-desc class="text-xs leading-relaxed opacity-80"></p>

                    <div class="flex items-center gap-2 pt-4">
                        <button type="button" data-lightbox-prev class="btn-romantic-outline px-4 py-2 text-xs">
                            <i data-lucide="chevron-left" class="size-4"></i>
                            <span>Prev</span>
                        </button>
                        <button type="button" data-lightbox-next class="btn-romantic-outline px-4 py-2 text-xs">
                            <span>Next</span>
                            <i data-lucide="chevron-right" class="size-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-birthday-layout>
