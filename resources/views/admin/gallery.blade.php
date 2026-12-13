<x-admin-layout :pageTitle="$pageTitle">
    <div class="space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-pink-600">Real Memories Manager</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-950">Gallery & Memory Chapters</h1>
                <p class="text-sm text-slate-500">Upload real photos of {{ $birthday->girlfriend_name }} and both of you together.</p>
            </div>
            <a href="{{ route('birthday.memories') }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:border-pink-400">
                <i data-lucide="eye" class="size-4"></i>
                <span>View Public Gallery</span>
            </a>
        </div>

        {{-- Upload New Gallery Photo --}}
        <section class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-950">Upload New Photograph</h2>
            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @csrf
                <label class="block space-y-1">
                    <span class="text-xs font-semibold uppercase text-slate-500">Photo Title *</span>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g., Sunset Walk Together" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                </label>

                <label class="block space-y-1">
                    <span class="text-xs font-semibold uppercase text-slate-500">Category *</span>
                    <select name="category" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                        <option value="couple">Us Together (Couple)</option>
                        <option value="solo">{{ $birthday->girlfriend_name }} Solo</option>
                        <option value="special">Special Moment</option>
                        <option value="hero">Hero Portrait</option>
                    </select>
                </label>

                <label class="block space-y-1">
                    <span class="text-xs font-semibold uppercase text-slate-500">Date Taken</span>
                    <input type="date" name="taken_on" value="{{ old('taken_on') }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                </label>

                <label class="block space-y-1">
                    <span class="text-xs font-semibold uppercase text-slate-500">Attach To Memory Chapter</span>
                    <select name="memory_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                        <option value="">— Standalone Gallery Photo —</option>
                        @foreach($memories as $memory)
                            <option value="{{ $memory->id }}">{{ $memory->title }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block space-y-1">
                    <span class="text-xs font-semibold uppercase text-slate-500">Sort Order</span>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                </label>

                <label class="block space-y-1">
                    <span class="text-xs font-semibold uppercase text-slate-500">Photo File (JPG/PNG/WebP, max 8MB) *</span>
                    <input type="file" name="image" accept="image/*" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </label>

                <label class="block space-y-1 md:col-span-2 lg:col-span-1">
                    <span class="text-xs font-semibold uppercase text-slate-500">Romantic Caption</span>
                    <input type="text" name="caption" value="{{ old('caption') }}" placeholder="Short heartfelt caption" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                </label>

                <label class="block space-y-1 md:col-span-2">
                    <span class="text-xs font-semibold uppercase text-slate-500">Memory Story / Description</span>
                    <textarea name="memory_description" rows="2" placeholder="What happened in this moment?" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('memory_description') }}</textarea>
                </label>

                <div class="flex items-center justify-between gap-4 md:col-span-2 lg:col-span-3">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" checked class="size-4 accent-pink-600">
                        <span>Feature on Homepage / Wishes</span>
                    </label>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-pink-500 to-purple-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-pink-500/20">
                        <i data-lucide="upload" class="size-4"></i>
                        <span>Upload Photo</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Existing Gallery Photos --}}
        <section class="space-y-4">
            <h2 class="text-lg font-bold text-slate-950">Uploaded Photos ({{ $images->count() }})</h2>
            @if($images->isEmpty())
                <div class="rounded-3xl border border-dashed border-rose-200 bg-white p-8 text-center text-sm text-slate-500">
                    No photos uploaded yet. Use the form above to upload your real memories!
                </div>
            @else
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($images as $image)
                        <div class="overflow-hidden rounded-3xl border border-rose-100 bg-white shadow-sm">
                            <img src="{{ $image->image_url }}" alt="{{ $image->title }}" class="h-56 w-full object-cover">
                            <form method="POST" action="{{ route('admin.gallery.update', $image) }}" enctype="multipart/form-data" class="space-y-3 p-4">
                                @csrf
                                @method('PATCH')
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="title" value="{{ $image->title }}" required class="col-span-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold">
                                    <select name="category" class="rounded-lg border border-slate-200 px-2.5 py-2 text-xs">
                                        @foreach(['couple' => 'Couple', 'solo' => 'Solo', 'special' => 'Special', 'hero' => 'Hero'] as $key => $label)
                                            <option value="{{ $key }}" @selected($image->category === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="sort_order" value="{{ $image->sort_order }}" class="rounded-lg border border-slate-200 px-2.5 py-2 text-xs" title="Sort Order">
                                </div>

                                <input type="text" name="caption" value="{{ $image->caption }}" placeholder="Caption" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
                                <input type="date" name="taken_on" value="{{ $image->taken_on?->format('Y-m-d') }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
                                <textarea name="memory_description" rows="2" placeholder="Memory story..." class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">{{ $image->memory_description }}</textarea>
                                <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500">

                                <div class="flex items-center justify-between pt-1">
                                    <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600">
                                        <input type="checkbox" name="is_featured" value="1" @checked($image->is_featured) class="accent-pink-600">
                                        <span>Featured</span>
                                    </label>
                                    <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-pink-600">Save</button>
                                </div>
                            </form>

                            <form method="POST" action="{{ route('admin.gallery.destroy', $image) }}" class="border-t border-rose-100 px-4 py-2.5 text-right">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this photo?')" class="text-xs font-semibold text-rose-600 hover:underline">Delete Photo</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Memory Chapters --}}
        <section class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-950">Create Memory Album Card</h2>
            <form method="POST" action="{{ route('admin.memories.store') }}" enctype="multipart/form-data" class="mt-4 grid gap-4 md:grid-cols-3">
                @csrf
                <input type="text" name="title" required placeholder="Memory Title" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <input type="text" name="date_label" placeholder="Date Label (e.g., Monsoon Evening)" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <select name="category" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    <option value="couple">Couple</option>
                    <option value="solo">Solo</option>
                    <option value="special">Special</option>
                </select>
                <input type="date" name="memory_date" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <input type="text" name="location" placeholder="Location (optional)" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                <input type="file" name="cover_image" accept="image/*" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                <textarea name="caption" rows="2" placeholder="Memory story..." class="rounded-xl border border-slate-200 px-3 py-2 text-sm md:col-span-2"></textarea>
                <div class="flex items-end justify-end">
                    <button type="submit" class="rounded-xl bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">Add Memory Chapter</button>
                </div>
            </form>

            @if($memories->isNotEmpty())
                <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($memories as $memory)
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <p class="font-semibold text-slate-900">{{ $memory->title }}</p>
                            <p class="text-xs text-slate-500">{{ $memory->date_label ?: $memory->memory_date?->format('M d, Y') }}</p>
                            @if($memory->caption)
                                <p class="mt-2 text-xs text-slate-600">{{ $memory->caption }}</p>
                            @endif
                            <form method="POST" action="{{ route('admin.memories.destroy', $memory) }}" class="mt-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-admin-layout>
