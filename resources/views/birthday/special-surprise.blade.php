<x-birthday-layout :birthday="$birthday" :site="$site" :pageTitle="$pageTitle">
    <section class="px-4 py-12 sm:px-6 lg:py-20">
        <div class="mx-auto max-w-4xl text-center">
            <div data-reveal>
                <p class="font-script text-3xl text-pink-600 dark:text-pink-300">Tap To Unwrap</p>
                <h1 class="font-serif-display mt-2 text-3xl font-bold sm:text-5xl">
                    <span class="romantic-gradient-text">{{ $birthday->forever_heading }}</span>
                </h1>
                <p class="mt-3 text-sm opacity-80 sm:text-base">
                    Click the birthday gift box below to open your special question.
                </p>
            </div>

            <div class="gift-box-stage my-12" data-reveal>
                <div
                    role="button"
                    tabindex="0"
                    data-gift-box
                    class="gift-box-wrap"
                    aria-label="Open birthday surprise gift box"
                >
                    <div class="gift-lid">
                        <div class="gift-ribbon-bow">
                            <span class="gift-ribbon-loop"></span>
                            <span class="gift-ribbon-loop right"></span>
                        </div>
                    </div>
                    <div class="gift-body">
                        <div class="gift-vertical-ribbon"></div>
                    </div>
                </div>
                <p class="mt-5 text-xs font-semibold uppercase tracking-[0.25em] opacity-70">
                    Tap the gift box ✨
                </p>
            </div>

            <div data-forever-reveal class="hidden">
                @include('birthday.partials.forever-question', ['birthday' => $birthday, 'choice' => $choice])
            </div>
        </div>
    </section>
</x-birthday-layout>
