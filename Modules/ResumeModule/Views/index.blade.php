<x-dashboard-layout title="{{ $title }}" :profile="['name' => $profileRecord->name, 'avatar' => $profileRecord->avatar_path]">
    <section class="module-page">
        @include('modules.partials.status')

        <div class="page-header">
            <div>
                <p class="eyebrow">Resume module</p>
                <h1>Resume Builder</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Manage education and preview resume-ready profile, skills, and experience data.</p>
            </div>
            <a class="button-primary" href="#education">Add Education</a>
        </div>

        <div class="manager-card">
            <div class="section-title">
                <div>
                    <p class="eyebrow">Live preview</p>
                    <h2>{{ $profileRecord->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $profileRecord->designation }}</p>
                </div>
                <a class="button-secondary" href="{{ route('modules.profile.index') }}">Edit Profile</a>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-300">{{ $profileRecord->bio }}</p>
            <div class="chip-row !px-0 !pb-0 !pt-4">
                @foreach ($skills->take(10) as $skill)
                    <span>{{ $skill->name }} · {{ $skill->level }}%</span>
                @endforeach
            </div>
        </div>

        <form id="education" class="manager-card" method="POST" action="{{ route('modules.education.store') }}">
            @csrf
            <div class="section-title">
                <div>
                    <p class="eyebrow">Education</p>
                    <h2>Add education</h2>
                </div>
                <button class="button-primary" type="submit">Save Education</button>
            </div>
            <div class="form-grid">
                <label class="field">Institution<input name="institution" required></label>
                <label class="field">Degree<input name="degree"></label>
                <label class="field">Field<input name="field"></label>
                <label class="field">Start Year<input type="number" name="start_year" min="1900" max="2100"></label>
                <label class="field">End Year<input type="number" name="end_year" min="1900" max="2100"></label>
                <label class="field md:col-span-2">Summary<textarea name="summary" rows="3"></textarea></label>
            </div>
        </form>

        <div class="records-grid">
            @forelse ($education as $item)
                <article class="record-card">
                    <form method="POST" action="{{ route('modules.education.update', $item->id) }}">
                        @csrf
                        @method('PATCH')
                        <div class="form-grid compact">
                            <label class="field">Institution<input name="institution" value="{{ $item->institution }}" required></label>
                            <label class="field">Degree<input name="degree" value="{{ $item->degree }}"></label>
                            <label class="field">Field<input name="field" value="{{ $item->field }}"></label>
                            <label class="field">Start Year<input type="number" name="start_year" min="1900" max="2100" value="{{ $item->start_year }}"></label>
                            <label class="field">End Year<input type="number" name="end_year" min="1900" max="2100" value="{{ $item->end_year }}"></label>
                            <label class="field md:col-span-2">Summary<textarea name="summary" rows="3">{{ $item->summary }}</textarea></label>
                        </div>
                        <div class="record-actions"><button class="button-secondary" type="submit">Update Education</button></div>
                    </form>
                    <form method="POST" action="{{ route('modules.education.destroy', $item->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button-danger" type="submit">Delete Education</button>
                    </form>
                </article>
            @empty
                <p class="empty-state">No education records yet.</p>
            @endforelse
        </div>
    </section>
</x-dashboard-layout>
