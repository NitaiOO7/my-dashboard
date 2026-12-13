<x-admin-layout :pageTitle="$pageTitle">
    <div class="space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-pink-600">Personalization & Media</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-950">Birthday & Website Settings</h1>
            <p class="text-sm text-slate-500">Update Pallabi's name, hero & couple photographs, music, romantic copy, and visual effects.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PATCH')

            {{-- Girlfriend & Hero Copy --}}
            <section class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Birthday Identity & Hero Text</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <label class="block space-y-1">
                        <span class="text-xs font-semibold uppercase text-slate-500">Girlfriend's Name *</span>
                        <input type="text" name="girlfriend_name" value="{{ old('girlfriend_name', $birthday->girlfriend_name) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <label class="block space-y-1">
                        <span class="text-xs font-semibold uppercase text-slate-500">Sweet Nickname</span>
                        <input type="text" name="nickname" value="{{ old('nickname', $birthday->nickname) }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <label class="block space-y-1">
                        <span class="text-xs font-semibold uppercase text-slate-500">Hero Heading *</span>
                        <input type="text" name="hero_heading" value="{{ old('hero_heading', $birthday->hero_heading) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <label class="block space-y-1">
                        <span class="text-xs font-semibold uppercase text-slate-500">Birthday Countdown Date & Time (optional)</span>
                        <input type="datetime-local" name="birthday_date" value="{{ old('birthday_date', $birthday->birthday_date?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <label class="block space-y-1 md:col-span-2">
                        <span class="text-xs font-semibold uppercase text-slate-500">Hero Subtitle *</span>
                        <textarea name="hero_subtitle" rows="2" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('hero_subtitle', $birthday->hero_subtitle) }}</textarea>
                    </label>
                </div>
            </section>

            {{-- Photographs & Background Music --}}
            <section class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Personal Photographs & Romantic Music</h2>
                <div class="mt-4 grid gap-6 md:grid-cols-2">
                    <div class="space-y-2 rounded-2xl border border-rose-100 bg-rose-50/40 p-4">
                        <span class="block text-xs font-bold uppercase text-slate-600">Hero Portrait Photo (Pallabi)</span>
                        @if($birthday->hero_image_url)
                            <img src="{{ $birthday->hero_image_url }}" alt="Hero preview" class="h-44 w-full rounded-xl object-cover">
                        @endif
                        <input type="file" name="hero_image" accept="image/*" class="w-full text-xs text-slate-600">
                    </div>

                    <div class="space-y-2 rounded-2xl border border-rose-100 bg-rose-50/40 p-4">
                        <span class="block text-xs font-bold uppercase text-slate-600">Couple Photograph (Wishes & Shared Moments)</span>
                        @if($birthday->couple_image_url)
                            <img src="{{ $birthday->couple_image_url }}" alt="Couple preview" class="h-44 w-full rounded-xl object-cover">
                        @endif
                        <input type="file" name="couple_image" accept="image/*" class="w-full text-xs text-slate-600">
                    </div>

                    <div class="space-y-2 rounded-2xl border border-rose-100 bg-rose-50/40 p-4">
                        <span class="block text-xs font-bold uppercase text-slate-600">Final Surprise Background Photo</span>
                        @if($birthday->final_background_path)
                            <img src="{{ $birthday->final_background_url }}" alt="Final background preview" class="h-44 w-full rounded-xl object-cover">
                        @endif
                        <input type="file" name="final_background" accept="image/*" class="w-full text-xs text-slate-600">
                    </div>

                    <div class="space-y-3 rounded-2xl border border-rose-100 bg-rose-50/40 p-4">
                        <label class="block space-y-1">
                            <span class="text-xs font-bold uppercase text-slate-600">Music Track Title</span>
                            <input type="text" name="music_title" value="{{ old('music_title', $birthday->music_title) }}" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                        </label>
                        <label class="block space-y-1">
                            <span class="text-xs font-bold uppercase text-slate-600">Upload Background Music (MP3 / WAV / OGG)</span>
                            <input type="file" name="music_file" accept="audio/*" class="w-full text-xs text-slate-600">
                        </label>
                        @if($birthday->music_url)
                            <audio controls src="{{ $birthday->music_url }}" class="w-full"></audio>
                        @else
                            <p class="text-xs text-slate-500">No MP3 uploaded yet — the site plays a gentle built-in romantic melody when Play is clicked.</p>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Forever & Final Surprise Copy --}}
            <section class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Forever Question & Final Surprise Copy</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <label class="block space-y-1">
                        <span class="text-xs font-semibold uppercase text-slate-500">Special Surprise Heading *</span>
                        <input type="text" name="forever_heading" value="{{ old('forever_heading', $birthday->forever_heading) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <label class="block space-y-1">
                        <span class="text-xs font-semibold uppercase text-slate-500">Forever Question *</span>
                        <input type="text" name="forever_question" value="{{ old('forever_question', $birthday->forever_question) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <label class="block space-y-1 md:col-span-2">
                        <span class="text-xs font-semibold uppercase text-slate-500">Final Surprise Heading *</span>
                        <input type="text" name="final_heading" value="{{ old('final_heading', $birthday->final_heading) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <label class="block space-y-1 md:col-span-2">
                        <span class="text-xs font-semibold uppercase text-slate-500">Final Romantic Message *</span>
                        <textarea name="final_message" rows="5" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('final_message', $birthday->final_message) }}</textarea>
                    </label>
                </div>
            </section>

            {{-- Theme, SEO & Effects --}}
            <section class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Website Theme, SEO & Effects</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <label class="block space-y-1">
                        <span class="text-xs font-semibold uppercase text-slate-500">SEO Site Title *</span>
                        <input type="text" name="site_title" value="{{ old('site_title', $site->site_title) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    </label>
                    <label class="block space-y-1">
                        <span class="text-xs font-semibold uppercase text-slate-500">Romantic Theme Preset *</span>
                        <select name="theme_preset" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            <option value="rose-gold-lavender" @selected($site->theme_preset === 'rose-gold-lavender')>Rose Gold & Lavender (Signature)</option>
                            <option value="velvet-evening" @selected($site->theme_preset === 'velvet-evening')>Velvet Candlelight Evening</option>
                            <option value="blush-cream" @selected($site->theme_preset === 'blush-cream')>Soft Blush & Cream White</option>
                        </select>
                    </label>
                    <label class="block space-y-1 md:col-span-2">
                        <span class="text-xs font-semibold uppercase text-slate-500">Meta Description</span>
                        <input type="text" name="meta_description" value="{{ old('meta_description', $site->meta_description) }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    </label>

                    <div class="grid grid-cols-3 gap-3 md:col-span-2">
                        <label class="block space-y-1">
                            <span class="text-xs font-semibold text-slate-500">Primary Pink</span>
                            <input type="color" name="primary_color" value="{{ old('primary_color', $site->primary_color) }}" class="h-11 w-full rounded-xl border border-slate-200">
                        </label>
                        <label class="block space-y-1">
                            <span class="text-xs font-semibold text-slate-500">Romantic Purple</span>
                            <input type="color" name="secondary_color" value="{{ old('secondary_color', $site->secondary_color) }}" class="h-11 w-full rounded-xl border border-slate-200">
                        </label>
                        <label class="block space-y-1">
                            <span class="text-xs font-semibold text-slate-500">Rose Gold</span>
                            <input type="color" name="accent_color" value="{{ old('accent_color', $site->accent_color) }}" class="h-11 w-full rounded-xl border border-slate-200">
                        </label>
                    </div>

                    <div class="flex flex-wrap gap-5 pt-2 text-sm font-medium text-slate-700 md:col-span-2">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="enable_floating_hearts" value="1" @checked($site->enable_floating_hearts) class="accent-pink-600">
                            <span>Floating Hearts</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="enable_sparkles" value="1" @checked($site->enable_sparkles) class="accent-pink-600">
                            <span>Glowing Sparkles</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="enable_custom_cursor" value="1" @checked($site->enable_custom_cursor) class="accent-pink-600">
                            <span>Desktop Romantic Cursor</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="enable_preloader" value="1" @checked($site->enable_preloader) class="accent-pink-600">
                            <span>Preloader Screen</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="music_enabled" value="1" @checked($site->music_enabled) class="accent-pink-600">
                            <span>Music Player Controls</span>
                        </label>
                    </div>
                </div>
            </section>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-pink-500 to-purple-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-pink-500/25">
                    <i data-lucide="save" class="size-4"></i>
                    <span>Save All Settings</span>
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
