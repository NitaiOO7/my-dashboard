<div class="space-y-8">
    <div class="romantic-glass mx-auto max-w-2xl rounded-[2.2rem] p-8 text-center sm:p-12">
        <p class="font-script text-3xl text-pink-600 dark:text-pink-300">Just One Question</p>
        <h2 class="font-serif-display mt-2 text-3xl font-bold sm:text-4xl">
            <span class="romantic-gradient-text">{{ $birthday->forever_question }}</span>
        </h2>
        <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed opacity-80">
            No pressure, only honesty and a whole lot of love. Choose whichever feels right in your heart today.
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <button
                type="button"
                data-forever-btn="yes"
                data-endpoint="{{ route('birthday.forever.respond') }}"
                class="btn-romantic px-8 py-4 text-base"
            >
                <span>YES, FOREVER! ❤️</span>
            </button>

            <button
                type="button"
                data-forever-btn="no"
                data-endpoint="{{ route('birthday.forever.respond') }}"
                class="btn-romantic-outline px-8 py-4 text-base"
            >
                <span>NO 🙈</span>
            </button>
        </div>
    </div>

    {{-- Dinner Invitation (YES) --}}
    <div data-invite-yes class="{{ $choice === 'yes' ? '' : 'hidden' }} romantic-glass mx-auto max-w-2xl rounded-[2.2rem] p-8 text-center sm:p-10">
        <span class="inline-flex items-center gap-2 rounded-full bg-pink-500/15 px-4 py-1 text-xs font-semibold uppercase tracking-widest text-pink-600 dark:text-pink-300">
            <i data-lucide="sparkles" class="size-3.5"></i>
            <span>Dinner Date Unlocked</span>
        </span>
        <h3 class="font-serif-display mt-4 text-2xl font-bold sm:text-3xl">
            Then it's a date! Let's make this birthday unforgettable.
        </h3>
        <div class="mt-6 grid grid-cols-2 gap-3 text-left text-sm sm:grid-cols-4">
            <div class="rounded-2xl bg-white/55 p-3 dark:bg-white/5">🌹 Romantic Candlelight Dinner</div>
            <div class="rounded-2xl bg-white/55 p-3 dark:bg-white/5">🍽️ Dinner Together</div>
            <div class="rounded-2xl bg-white/55 p-3 dark:bg-white/5">✨ A Beautiful Evening</div>
            <div class="rounded-2xl bg-white/55 p-3 dark:bg-white/5">📸 Lots of Memories</div>
        </div>
        <div class="mt-7">
            <a href="{{ route('birthday.date-planner', ['choice' => 'yes']) }}" class="btn-romantic">
                <span>Yes, Let's Go for Dinner ❤️</span>
                <i data-lucide="arrow-right" class="size-4"></i>
            </a>
        </div>
    </div>

    {{-- Lunch Invitation (NO) --}}
    <div data-invite-no class="{{ $choice === 'no' ? '' : 'hidden' }} romantic-glass mx-auto max-w-2xl rounded-[2.2rem] p-8 text-center sm:p-10">
        <span class="inline-flex items-center gap-2 rounded-full bg-purple-500/15 px-4 py-1 text-xs font-semibold uppercase tracking-widest text-purple-700 dark:text-purple-200">
            <i data-lucide="sun" class="size-3.5"></i>
            <span>Sweet Afternoon Invite</span>
        </span>
        <h3 class="font-serif-display mt-4 text-2xl font-bold sm:text-3xl">
            That's okay! How about a lovely afternoon together?
        </h3>
        <p class="mt-2 text-sm opacity-80">
            Haha! Okay, {{ $birthday->girlfriend_name }}! No pressure. But can I still steal a little time with you? 🥺❤️
        </p>
        <div class="mt-6 grid grid-cols-2 gap-3 text-left text-sm sm:grid-cols-4">
            <div class="rounded-2xl bg-white/55 p-3 dark:bg-white/5">☀️ A Lovely Afternoon</div>
            <div class="rounded-2xl bg-white/55 p-3 dark:bg-white/5">🍕 Lunch Together</div>
            <div class="rounded-2xl bg-white/55 p-3 dark:bg-white/5">😊 Good Conversations</div>
            <div class="rounded-2xl bg-white/55 p-3 dark:bg-white/5">❤️ Beautiful Memories</div>
        </div>
        <div class="mt-7">
            <a href="{{ route('birthday.date-planner', ['choice' => 'no']) }}" class="btn-romantic">
                <span>Yes, Let's Go for Lunch ❤️</span>
                <i data-lucide="arrow-right" class="size-4"></i>
            </a>
        </div>
    </div>
</div>
