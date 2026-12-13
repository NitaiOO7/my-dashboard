@props([
    'src' => null,
    'alt' => 'Special photograph',
    'caption' => null,
    'placeholderTitle' => 'Real Photo Frame',
    'placeholderSubtitle' => 'Upload this real photograph from Admin → Settings or Gallery',
    'aspectClass' => 'aspect-[4/5]',
])

<div {{ $attributes->merge(['class' => 'polaroid-frame romantic-card-hover overflow-hidden']) }}>
    <div class="{{ $aspectClass }} relative w-full overflow-hidden rounded-2xl bg-gradient-to-br from-pink-100 via-purple-100 to-amber-50">
        @if($src)
            <img
                src="{{ $src }}"
                alt="{{ $alt }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-700 hover:scale-105"
            >
        @else
            <div class="flex h-full w-full flex-col items-center justify-center p-6 text-center text-purple-900/80">
                <div class="mb-3 flex size-16 items-center justify-center rounded-full bg-white/80 shadow-lg shadow-pink-500/15">
                    <i data-lucide="camera" class="size-7 text-pink-500"></i>
                </div>
                <p class="font-serif-display text-lg font-semibold">{{ $placeholderTitle }}</p>
                <p class="mt-1 max-w-xs text-xs leading-relaxed opacity-75">{{ $placeholderSubtitle }}</p>
            </div>
        @endif
    </div>
    @if($caption)
        <p class="font-script mt-3 text-center text-xl text-purple-900 dark:text-pink-100">{{ $caption }}</p>
    @endif
</div>
