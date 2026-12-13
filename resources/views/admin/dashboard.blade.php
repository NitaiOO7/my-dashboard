<x-admin-layout :pageTitle="$pageTitle">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-3xl border border-rose-200/70 bg-white/90 p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-pink-600">Surprise Control Center</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-950 sm:text-3xl">
                    Birthday Website for {{ $birthday->girlfriend_name }} ❤️
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage her real photos, romantic wishes, timeline milestones, background music, and date plans.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.gallery') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-pink-500 to-purple-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-pink-500/20">
                    <i data-lucide="upload" class="size-4"></i>
                    <span>Upload Photos</span>
                </a>
                <a href="{{ route('birthday.home') }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:border-pink-300">
                    <i data-lucide="eye" class="size-4"></i>
                    <span>Open Surprise Site</span>
                </a>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            @php
                $cards = [
                    ['Gallery Photos', $stats['gallery_count'], 'images', 'admin.gallery'],
                    ['Memories', $stats['memories_count'], 'sparkles', 'admin.gallery'],
                    ['Wishes & Notes', $stats['messages_count'], 'mail-heart', 'admin.messages'],
                    ['Story Milestones', $stats['milestones_count'], 'heart-handshake', 'admin.messages'],
                    ['Date Plans', $stats['invitations_count'], 'calendar-heart', 'admin.messages'],
                ];
            @endphp
            @foreach($cards as [$label, $count, $icon, $route])
                <a href="{{ route($route) }}" class="rounded-2xl border border-rose-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-pink-300">
                    <div class="flex items-center justify-between text-pink-600">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</span>
                        <i data-lucide="{{ $icon }}" class="size-4"></i>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-950">{{ $count }}</p>
                </a>
            @endforeach
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Photo Checklist --}}
            <div class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm lg:col-span-5">
                <h2 class="text-lg font-bold text-slate-950">Personalization Checklist</h2>
                <p class="mt-1 text-xs text-slate-500">Upload real photos so her surprise feels 100% personal.</p>

                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex items-center justify-between rounded-xl bg-rose-50/70 px-4 py-3">
                        <span>Hero Portrait Photo</span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $birthday->hero_image_path ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $birthday->hero_image_path ? 'Uploaded' : 'Pending' }}
                        </span>
                    </li>
                    <li class="flex items-center justify-between rounded-xl bg-rose-50/70 px-4 py-3">
                        <span>Couple Photograph</span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $birthday->couple_image_path ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $birthday->couple_image_path ? 'Uploaded' : 'Pending' }}
                        </span>
                    </li>
                    <li class="flex items-center justify-between rounded-xl bg-rose-50/70 px-4 py-3">
                        <span>Gallery Photographs</span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $stats['gallery_count'] > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $stats['gallery_count'] }} Photos
                        </span>
                    </li>
                    <li class="flex items-center justify-between rounded-xl bg-rose-50/70 px-4 py-3">
                        <span>Background Music Track</span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $birthday->music_path ? 'bg-emerald-100 text-emerald-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ $birthday->music_path ? 'Custom MP3' : 'Soft Built-in Melody' }}
                        </span>
                    </li>
                </ul>

                <div class="mt-5">
                    <a href="{{ route('admin.settings') }}" class="text-sm font-semibold text-pink-600 hover:underline">
                        Configure photos, music & settings →
                    </a>
                </div>
            </div>

            {{-- Recent Date Submissions --}}
            <div class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm lg:col-span-7">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-950">Pallabi's Date Planner Submissions</h2>
                        <p class="text-xs text-slate-500">Latest answers from the Forever Question & Date Planner.</p>
                    </div>
                    <a href="{{ route('admin.messages') }}#date-plans" class="text-xs font-semibold text-pink-600 hover:underline">View All</a>
                </div>

                @if($recentInvitations->isEmpty())
                    <div class="mt-5 rounded-2xl border border-dashed border-rose-200 p-6 text-center text-sm text-slate-500">
                        No date plans submitted yet. Once {{ $birthday->girlfriend_name }} responds on <code>/date-planner</code>, her choice will appear here!
                    </div>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach($recentInvitations as $invite)
                            <div class="rounded-2xl border border-rose-100 bg-rose-50/40 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-semibold text-slate-900">
                                        {{ ucfirst($invite->date_type) }} Date • {{ $invite->preferred_date->format('M d, Y') }} at {{ $invite->preferred_time }}
                                    </span>
                                    <span class="rounded-full bg-pink-100 px-2.5 py-0.5 text-xs font-semibold text-pink-700">
                                        Forever: {{ strtoupper($invite->forever_response) }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-slate-600">{{ $invite->dining_preference }}</p>
                                @if($invite->message)
                                    <p class="mt-2 rounded-xl bg-white p-2.5 text-xs italic text-slate-700">“{{ $invite->message }}”</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
