<x-dashboard-layout title="{{ $title }}">
    <section class="module-page">
        @include('modules.partials.status')

        <div class="page-header">
            <div>
                <p class="eyebrow">Achievement module</p>
                <h1>Achievement Tracker</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Add certificates, awards, milestones, proof links, dates, and gallery images.</p>
            </div>
            <a class="button-primary" href="#add-achievement">Add Achievement</a>
        </div>

        <form id="add-achievement" class="manager-card" method="POST" action="{{ route('modules.achievements.store') }}">
            @csrf
            <div class="section-title">
                <div>
                    <p class="eyebrow">New record</p>
                    <h2>Add achievement</h2>
                </div>
                <button class="button-primary" type="submit">Save Achievement</button>
            </div>
            <div class="form-grid">
                <label class="field">Title<input name="title" required></label>
                <label class="field">Type<input name="type" value="certificate" required></label>
                <label class="field">Issuer<input name="issuer"></label>
                <label class="field">Earned On<input type="date" name="earned_on"></label>
                <label class="field">Proof URL<input name="proof_url" placeholder="https://..."></label>
                <label class="field">Image URL<input name="image_path" placeholder="https://..."></label>
                <label class="field md:col-span-2">Description<textarea name="description" rows="3"></textarea></label>
            </div>
        </form>

        <div class="records-grid">
            @forelse ($achievements as $achievement)
                <article class="record-card">
                    <form method="POST" action="{{ route('modules.achievements.update', $achievement->id) }}">
                        @csrf
                        @method('PATCH')
                        <div class="form-grid compact">
                            <label class="field">Title<input name="title" value="{{ $achievement->title }}" required></label>
                            <label class="field">Type<input name="type" value="{{ $achievement->type }}" required></label>
                            <label class="field">Issuer<input name="issuer" value="{{ $achievement->issuer }}"></label>
                            <label class="field">Earned On<input type="date" name="earned_on" value="{{ $achievement->earned_on }}"></label>
                            <label class="field">Proof URL<input name="proof_url" value="{{ $achievement->proof_url }}"></label>
                            <label class="field">Image URL<input name="image_path" value="{{ $achievement->image_path }}"></label>
                            <label class="field md:col-span-2">Description<textarea name="description" rows="3">{{ $achievement->description }}</textarea></label>
                        </div>
                        <div class="record-actions">
                            <button class="button-secondary" type="submit">Update Achievement</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('modules.achievements.destroy', $achievement->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button-danger" type="submit">Delete Achievement</button>
                    </form>
                </article>
            @empty
                <p class="empty-state">No achievements yet. Add your first certificate, award, or milestone.</p>
            @endforelse
        </div>
    </section>
</x-dashboard-layout>
