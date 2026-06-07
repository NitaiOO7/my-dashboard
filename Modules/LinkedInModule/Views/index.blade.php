<x-dashboard-layout title="{{ $title }}" :profile="['name' => $profileRecord->name, 'email' => $profileRecord->email, 'avatar' => $profileRecord->avatar_path]">
    <section class="module-page">
        @include('modules.partials.status')

        <div class="page-header">
            <div>
                <p class="eyebrow">Career module</p>
                <h1>Experience & Social Links</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Manage work experience, LinkedIn-style timeline entries, and social media links.</p>
            </div>
            <div class="header-actions">
                <a class="button-secondary" href="#social-links">Social Links</a>
                <a class="button-primary" href="#experience">Add Experience</a>
            </div>
        </div>

        <div id="experience" class="manager-card">
            <div class="section-title">
                <div>
                    <p class="eyebrow">Experience</p>
                    <h2>Add work experience</h2>
                </div>
            </div>
            <form class="form-grid" method="POST" action="{{ route('modules.experience.store') }}">
                @csrf
                <label class="field">Company<input name="company" required></label>
                <label class="field">Role<input name="role" required></label>
                <label class="field">Started On<input type="date" name="started_on"></label>
                <label class="field">Ended On<input type="date" name="ended_on"></label>
                <label class="toggle-field"><input type="checkbox" name="is_current" value="1"> Current role</label>
                <label class="field md:col-span-2">Summary<textarea name="summary" rows="3"></textarea></label>
                <button class="button-primary" type="submit">Add Experience</button>
            </form>
        </div>

        <div class="records-grid">
            @forelse ($experiences as $experience)
                <article class="record-card">
                    <form method="POST" action="{{ route('modules.experience.update', $experience->id) }}">
                        @csrf
                        @method('PATCH')
                        <div class="form-grid compact">
                            <label class="field">Company<input name="company" value="{{ $experience->company }}" required></label>
                            <label class="field">Role<input name="role" value="{{ $experience->role }}" required></label>
                            <label class="field">Started On<input type="date" name="started_on" value="{{ $experience->started_on }}"></label>
                            <label class="field">Ended On<input type="date" name="ended_on" value="{{ $experience->ended_on }}"></label>
                            <label class="toggle-field"><input type="checkbox" name="is_current" value="1" @checked($experience->is_current)> Current role</label>
                            <label class="field md:col-span-2">Summary<textarea name="summary" rows="3">{{ $experience->summary }}</textarea></label>
                        </div>
                        <div class="record-actions"><button class="button-secondary" type="submit">Update Experience</button></div>
                    </form>
                    <form method="POST" action="{{ route('modules.experience.destroy', $experience->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button-danger" type="submit">Delete Experience</button>
                    </form>
                </article>
            @empty
                <p class="empty-state">No experience added yet.</p>
            @endforelse
        </div>

        <div id="social-links" class="manager-card">
            <div class="section-title">
                <div>
                    <p class="eyebrow">Social links</p>
                    <h2>Add LinkedIn, GitHub, portfolio, and other profiles</h2>
                </div>
            </div>
            <form class="inline-form" method="POST" action="{{ route('modules.social.store') }}">
                @csrf
                <label class="field">Platform<input name="platform" placeholder="LinkedIn" required></label>
                <label class="field">Label<input name="label" placeholder="Nitai on LinkedIn"></label>
                <label class="field wide">URL<input name="url" placeholder="https://..." required></label>
                <label class="toggle-field"><input type="checkbox" name="is_public" value="1" checked> Public</label>
                <button class="button-primary" type="submit">Add Link</button>
            </form>
        </div>

        <div class="module-table-card">
            <div class="module-table-scroll">
                <table class="module-table">
                    <thead>
                        <tr>
                            <th>Platform</th>
                            <th>Label</th>
                            <th>URL</th>
                            <th>Visibility</th>
                            <th>Open Link</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($socialLinks as $link)
                            <tr>
                                <td class="font-semibold text-slate-900 dark:text-white">{{ $link->platform }}</td>
                                <td>{{ $link->label ?: '—' }}</td>
                                <td class="max-w-[360px] truncate">{{ $link->url }}</td>
                                <td>{{ $link->is_public ? 'Public' : 'Private' }}</td>
                                <td><a class="link-action" href="{{ $link->url }}" target="_blank" rel="noopener">Open link</a></td>
                                <td>
                                    <details>
                                        <summary class="button-secondary cursor-pointer">Edit</summary>
                                        <form class="mt-3 min-w-[480px]" method="POST" action="{{ route('modules.social.update', $link->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <div class="form-grid compact">
                                                <label class="field">Platform<input name="platform" value="{{ $link->platform }}" required></label>
                                                <label class="field">Label<input name="label" value="{{ $link->label }}"></label>
                                                <label class="field md:col-span-2">URL<input name="url" value="{{ $link->url }}" required></label>
                                                <label class="toggle-field"><input type="checkbox" name="is_public" value="1" @checked($link->is_public)> Public</label>
                                            </div>
                                            <div class="record-actions"><button class="button-secondary" type="submit">Update Link</button></div>
                                        </form>
                                        <form class="mt-2" method="POST" action="{{ route('modules.social.destroy', $link->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button-danger" type="submit">Delete Link</button>
                                        </form>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">No social links yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-dashboard-layout>
