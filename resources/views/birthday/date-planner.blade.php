<x-birthday-layout :birthday="$birthday" :site="$site" :pageTitle="$pageTitle">
    @php
        $isDinner = $dateType === 'dinner';
        $showFormInitially = $errors->any() || ! session('date_planned');
    @endphp

    <section class="px-4 py-10 sm:px-6 lg:py-16">
        <div class="mx-auto max-w-4xl">
            <div class="mb-10 text-center" data-reveal>
                <p class="font-script text-3xl text-pink-600 dark:text-pink-300">Birthday Celebration Plan</p>
                <h1 class="font-serif-display mt-2 text-3xl font-bold sm:text-5xl">
                    <span class="romantic-gradient-text">So, My Beautiful {{ $birthday->girlfriend_name }}, Let's Celebrate Together! ❤️</span>
                </h1>

                <div class="mt-5 inline-flex rounded-full p-1 romantic-glass">
                    <a
                        href="{{ route('birthday.date-planner', ['choice' => 'yes']) }}"
                        class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $isDinner ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white' : 'opacity-75 hover:opacity-100' }}"
                    >
                        🌹 Dinner Date
                    </a>
                    <a
                        href="{{ route('birthday.date-planner', ['choice' => 'no']) }}"
                        class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ ! $isDinner ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white' : 'opacity-75 hover:opacity-100' }}"
                    >
                        ☀️ Lunch Date
                    </a>
                </div>
            </div>

            @if(session('date_planned'))
                <div data-date-planned-celebrate class="romantic-glass mb-8 rounded-[2rem] border-pink-400/50 p-8 text-center" data-reveal>
                    <div class="mx-auto mb-3 flex size-14 items-center justify-center rounded-full bg-gradient-to-br from-pink-500 to-purple-600 text-white shadow-lg shadow-pink-500/30">
                        <i data-lucide="calendar-check-2" class="size-7"></i>
                    </div>
                    <h2 class="font-serif-display text-3xl font-bold text-pink-600 dark:text-pink-300">
                        {{ session('date_planned') }}
                    </h2>
                    @if($latestInvitation)
                        <p class="mt-3 text-sm opacity-85">
                            <strong>{{ ucfirst($latestInvitation->date_type) }}</strong> •
                            {{ $latestInvitation->preferred_date->format('l, F j, Y') }} at {{ $latestInvitation->preferred_time }} •
                            {{ $latestInvitation->dining_preference }}
                        </p>
                        @if($latestInvitation->message)
                            <p class="mt-2 font-script text-xl text-purple-800 dark:text-pink-200">“{{ $latestInvitation->message }}”</p>
                        @endif
                    @endif
                    <p class="mt-3 text-xs opacity-70">
                        Saved to our personal birthday plan (this is our personal date plan, not an external reservation).
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('birthday.final-surprise') }}" class="btn-romantic">
                            <span>See One Last Surprise ❤️</span>
                            <i data-lucide="arrow-right" class="size-4"></i>
                        </a>
                    </div>
                </div>
            @endif

            {{-- Invitation Card --}}
            <div class="romantic-glass mb-8 rounded-[2.2rem] p-8 text-center sm:p-10" data-reveal>
                @if($isDinner)
                    <p class="font-script text-2xl text-pink-600 dark:text-pink-300">Evening Invitation</p>
                    <h2 class="font-serif-display mt-1 text-2xl font-bold sm:text-3xl">
                        Then it's a date! Let's make this birthday unforgettable.
                    </h2>
                    <div class="mt-6 grid grid-cols-2 gap-3 text-left text-sm sm:grid-cols-4">
                        <div class="rounded-2xl bg-white/55 p-3.5 dark:bg-white/5">🌹 Romantic Candlelight Dinner</div>
                        <div class="rounded-2xl bg-white/55 p-3.5 dark:bg-white/5">🍽️ Dinner Together</div>
                        <div class="rounded-2xl bg-white/55 p-3.5 dark:bg-white/5">✨ A Beautiful Evening</div>
                        <div class="rounded-2xl bg-white/55 p-3.5 dark:bg-white/5">📸 Lots of Memories</div>
                    </div>
                    <div class="mt-7">
                        <button type="button" data-open-date-form class="btn-romantic">
                            <span>Yes, Let's Go for Dinner ❤️</span>
                        </button>
                    </div>
                @else
                    <p class="font-script text-2xl text-purple-700 dark:text-purple-200">Afternoon Invitation</p>
                    <h2 class="font-serif-display mt-1 text-2xl font-bold sm:text-3xl">
                        That's okay! How about a lovely afternoon together?
                    </h2>
                    <div class="mt-6 grid grid-cols-2 gap-3 text-left text-sm sm:grid-cols-4">
                        <div class="rounded-2xl bg-white/55 p-3.5 dark:bg-white/5">☀️ A Lovely Afternoon</div>
                        <div class="rounded-2xl bg-white/55 p-3.5 dark:bg-white/5">🍕 Lunch Together</div>
                        <div class="rounded-2xl bg-white/55 p-3.5 dark:bg-white/5">😊 Good Conversations</div>
                        <div class="rounded-2xl bg-white/55 p-3.5 dark:bg-white/5">❤️ Beautiful Memories</div>
                    </div>
                    <div class="mt-7">
                        <button type="button" data-open-date-form class="btn-romantic">
                            <span>Yes, Let's Go for Lunch ❤️</span>
                        </button>
                    </div>
                @endif
            </div>

            {{-- Date Confirmation Form --}}
            <div id="date-confirmation-section" class="romantic-glass rounded-[2.2rem] p-6 sm:p-10 {{ $showFormInitially ? '' : 'hidden' }}" data-reveal>
                <div class="mb-6 border-b border-pink-300/30 pb-4">
                    <h3 class="font-serif-display text-2xl font-bold">Plan Our Personal {{ ucfirst($dateType) }} Date</h3>
                    <p class="mt-1 text-xs opacity-75">
                        Note: This saves our personal date plan together — no external booking or reservation is made automatically.
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-5 rounded-2xl border border-rose-300 bg-rose-50/90 p-4 text-xs text-rose-800">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('birthday.date-planner.store') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="forever_response" value="{{ $choice }}">
                    <input type="hidden" name="date_type" value="{{ $dateType }}">
                    <input type="hidden" name="guest_name" value="{{ $birthday->girlfriend_name }}">

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block space-y-1.5">
                            <span class="text-xs font-semibold uppercase tracking-wider opacity-80">Preferred Date</span>
                            <input
                                type="date"
                                name="preferred_date"
                                value="{{ old('preferred_date', now()->format('Y-m-d')) }}"
                                required
                                class="w-full rounded-2xl border border-pink-300/40 bg-white/75 px-4 py-3 text-sm text-purple-950 outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200"
                            >
                        </label>

                        <label class="block space-y-1.5">
                            <span class="text-xs font-semibold uppercase tracking-wider opacity-80">Preferred Time</span>
                            <input
                                type="time"
                                name="preferred_time"
                                value="{{ old('preferred_time', $isDinner ? '19:30' : '13:00') }}"
                                required
                                class="w-full rounded-2xl border border-pink-300/40 bg-white/75 px-4 py-3 text-sm text-purple-950 outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200"
                            >
                        </label>
                    </div>

                    <label class="block space-y-1.5">
                        <span class="text-xs font-semibold uppercase tracking-wider opacity-80">
                            {{ $isDinner ? 'Dinner Preference' : 'Lunch Preference' }}
                        </span>
                        <select
                            name="dining_preference"
                            required
                            class="w-full rounded-2xl border border-pink-300/40 bg-white/75 px-4 py-3 text-sm text-purple-950 outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200"
                        >
                            @if($isDinner)
                                @foreach(['Romantic Candlelight Dinner', 'Rooftop Evening Under Stars', 'Cozy Italian / Pasta Night', 'Homemade Dinner Date', 'Surprise Me ❤️'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('dining_preference') === $opt)>{{ $opt }}</option>
                                @endforeach
                            @else
                                @foreach(['Cute Garden Café Lunch', 'Cozy Pizza & Coffee Afternoon', 'Riverside / Scenic Lunch', 'Ice Cream & Long Drive Lunch', 'Surprise Me ❤️'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('dining_preference') === $opt)>{{ $opt }}</option>
                                @endforeach
                            @endif
                        </select>
                    </label>

                    <label class="block space-y-1.5">
                        <span class="text-xs font-semibold uppercase tracking-wider opacity-80">Optional Message For Me</span>
                        <textarea
                            name="message"
                            rows="3"
                            placeholder="Anything special you're craving, wearing, or wishing for..."
                            class="w-full rounded-2xl border border-pink-300/40 bg-white/75 px-4 py-3 text-sm text-purple-950 outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200"
                        >{{ old('message') }}</textarea>
                    </label>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                        <button type="submit" class="btn-romantic">
                            <span>Confirm Our Date Plan ❤️</span>
                            <i data-lucide="heart" class="size-4 fill-current"></i>
                        </button>

                        <a href="{{ route('birthday.final-surprise') }}" class="text-xs font-semibold underline-offset-4 hover:underline">
                            Skip to Final Surprise →
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-birthday-layout>
