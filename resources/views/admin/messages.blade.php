<x-admin-layout :pageTitle="$pageTitle">
    <div class="space-y-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-pink-600">Words & Chapters</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-950">Birthday Wishes, Love Story & Date Plans</h1>
        </div>

        {{-- Birthday Messages CRUD --}}
        <section class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-950">Add New Birthday Wish or Note</h2>
            <form method="POST" action="{{ route('admin.messages.store') }}" enctype="multipart/form-data" class="mt-4 grid gap-4 md:grid-cols-2">
                @csrf
                <input type="text" name="title" required placeholder="Title (e.g., A Letter From My Heart)" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <input type="text" name="salutation" placeholder="Salutation (e.g., Dear Pallabi,)" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <select name="section" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    <option value="wishes">Primary Wishes Section</option>
                    <option value="romantic_note">Romantic Side Note Card</option>
                    <option value="final">Final Surprise Note</option>
                </select>
                <input type="text" name="closing" placeholder="Closing (e.g., Happy Birthday, My Princess! ❤️)" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <textarea name="body" rows="4" required placeholder="Write your heartfelt message..." class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm md:col-span-2"></textarea>
                <input type="file" name="photo" accept="image/*" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                        <input type="checkbox" name="is_primary" value="1" class="accent-pink-600">
                        <span>Set as Main Typing Letter</span>
                    </label>
                    <input type="hidden" name="is_active" value="1">
                    <button type="submit" class="rounded-xl bg-gradient-to-r from-pink-500 to-purple-600 px-5 py-2.5 text-sm font-semibold text-white">Save Message</button>
                </div>
            </form>

            <div class="mt-6 space-y-4">
                @foreach($messages as $msg)
                    <div class="rounded-2xl border border-rose-100 bg-rose-50/30 p-5">
                        <form method="POST" action="{{ route('admin.messages.update', $msg) }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            @method('PATCH')
                            <div class="grid gap-3 md:grid-cols-3">
                                <input type="text" name="title" value="{{ $msg->title }}" required class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold">
                                <input type="text" name="salutation" value="{{ $msg->salutation }}" placeholder="Salutation" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                                <input type="text" name="closing" value="{{ $msg->closing }}" placeholder="Closing" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                            </div>
                            <textarea name="body" rows="4" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">{{ $msg->body }}</textarea>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-slate-600">
                                    <select name="section" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5">
                                        @foreach(['wishes' => 'Wishes', 'romantic_note' => 'Note Card', 'final' => 'Final'] as $k => $v)
                                            <option value="{{ $k }}" @selected($msg->section === $k)>{{ $v }}</option>
                                        @endforeach
                                    </select>
                                    <label class="inline-flex items-center gap-1.5">
                                        <input type="checkbox" name="is_primary" value="1" @checked($msg->is_primary) class="accent-pink-600">
                                        <span>Main Typing Letter</span>
                                    </label>
                                    <label class="inline-flex items-center gap-1.5">
                                        <input type="checkbox" name="is_active" value="1" @checked($msg->is_active) class="accent-pink-600">
                                        <span>Active</span>
                                    </label>
                                    <input type="file" name="photo" accept="image/*" class="text-xs">
                                </div>
                                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-pink-600">Update</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" class="mt-2 text-right">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this message?')" class="text-xs font-semibold text-rose-600 hover:underline">Delete Message</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Love Story Timeline Milestones --}}
        <section class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-950">Love Story Timeline Milestones</h2>
            <p class="mt-1 text-xs text-slate-500">Edit dates, captions, and upload real milestone photos for <code>/love-story</code>.</p>

            <form method="POST" action="{{ route('admin.milestones.store') }}" enctype="multipart/form-data" class="mt-4 grid gap-3 md:grid-cols-3">
                @csrf
                <input type="text" name="title" required placeholder="Milestone Title" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <input type="text" name="date_label" placeholder="Date Label (e.g., October 2024)" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <input type="date" name="milestone_date" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <textarea name="caption" rows="2" required placeholder="Milestone story caption..." class="rounded-xl border border-slate-200 px-3 py-2 text-sm md:col-span-2"></textarea>
                <div class="space-y-2">
                    <input type="file" name="photo" accept="image/*" class="w-full text-xs">
                    <input type="hidden" name="is_active" value="1">
                    <button type="submit" class="w-full rounded-xl bg-purple-700 px-4 py-2.5 text-xs font-semibold text-white">Add Milestone</button>
                </div>
            </form>

            <div class="mt-6 space-y-4">
                @foreach($milestones as $milestone)
                    <div class="rounded-2xl border border-slate-200 p-4">
                        <form method="POST" action="{{ route('admin.milestones.update', $milestone) }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            @method('PATCH')
                            <div class="grid gap-3 md:grid-cols-4">
                                <input type="text" name="title" value="{{ $milestone->title }}" required class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold md:col-span-2">
                                <input type="text" name="date_label" value="{{ $milestone->date_label }}" placeholder="Date label" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                                <input type="date" name="milestone_date" value="{{ $milestone->milestone_date?->format('Y-m-d') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                            </div>
                            <textarea name="caption" rows="2" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ $milestone->caption }}</textarea>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-3 text-xs">
                                    <input type="number" name="sort_order" value="{{ $milestone->sort_order }}" class="w-20 rounded-lg border border-slate-200 px-2 py-1.5" title="Order">
                                    <input type="text" name="icon" value="{{ $milestone->icon }}" class="w-32 rounded-lg border border-slate-200 px-2 py-1.5" placeholder="Lucide icon">
                                    <label class="inline-flex items-center gap-1.5 font-semibold">
                                        <input type="checkbox" name="is_active" value="1" @checked($milestone->is_active) class="accent-pink-600">
                                        <span>Visible</span>
                                    </label>
                                    <input type="file" name="photo" accept="image/*" class="text-xs">
                                </div>
                                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-pink-600">Save Milestone</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.milestones.destroy', $milestone) }}" class="mt-2 text-right">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Remove this milestone?')" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Date Planner Submissions --}}
        <section id="date-plans" class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-950">Submitted Date Plans ({{ $invitations->count() }})</h2>
            @if($invitations->isEmpty())
                <p class="mt-3 text-sm text-slate-500">No date invitations submitted yet.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach($invitations as $invite)
                        <div class="flex flex-col justify-between gap-4 rounded-2xl border border-rose-100 bg-rose-50/40 p-4 md:flex-row md:items-center">
                            <div>
                                <p class="font-semibold text-slate-900">
                                    {{ $invite->guest_name }} • {{ ucfirst($invite->date_type) }} Date (Forever: {{ strtoupper($invite->forever_response) }})
                                </p>
                                <p class="text-xs text-slate-600">
                                    {{ $invite->preferred_date->format('l, F j, Y') }} at {{ $invite->preferred_time }} — {{ $invite->dining_preference }}
                                </p>
                                @if($invite->message)
                                    <p class="mt-1 text-xs italic text-slate-700">“{{ $invite->message }}”</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('admin.date-invitations.update', $invite) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs">
                                        @foreach(['planned', 'confirmed', 'celebrated'] as $status)
                                            <option value="{{ $status }}" @selected($invite->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">Update</button>
                                </form>
                                <form method="POST" action="{{ route('admin.date-invitations.destroy', $invite) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-600">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-admin-layout>
