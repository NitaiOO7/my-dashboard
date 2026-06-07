<x-dashboard-layout title="{{ $title }}" :profile="['name' => $profileRecord->name, 'avatar' => $profileRecord->avatar_path]">
    <section class="module-page">
        @include('modules.partials.status')

        <div class="page-header">
            <div>
                <p class="eyebrow">Editable profile</p>
                <h1>Profile Manager</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Update your identity, public bio, contact details, avatar URL, and skill matrix from one screen.</p>
            </div>
            <a class="button-primary" href="#skills">Add Skill</a>
        </div>

        <form class="manager-card" method="POST" action="{{ route('modules.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="section-title">
                <div>
                    <p class="eyebrow">Profile details</p>
                    <h2>Edit personal information</h2>
                </div>
                <button class="button-primary" type="submit">Save Profile</button>
            </div>
            <div class="avatar-upload mb-5">
                <img src="{{ $profileRecord->avatar_path }}" alt="{{ $profileRecord->name }}">
                <div class="flex-1">
                    <label class="field">Upload Profile Picture<input type="file" name="avatar_upload" accept="image/*"></label>
                    <p class="mt-2 text-xs font-medium text-slate-500 dark:text-slate-400">Upload a JPG, PNG, or WebP image up to 100MB, or paste an avatar URL below.</p>
                </div>
            </div>
            <div class="form-grid">
                <label class="field">Name<input name="name" value="{{ old('name', $profileRecord->name) }}" required></label>
                <label class="field">Designation<input name="designation" value="{{ old('designation', $profileRecord->designation) }}"></label>
                <label class="field">Email<input type="email" name="email" value="{{ old('email', $profileRecord->email) }}"></label>
                <label class="field">Phone<input name="phone" value="{{ old('phone', $profileRecord->phone) }}"></label>
                <label class="field">Location<input name="location" value="{{ old('location', $profileRecord->location) }}"></label>
                <label class="field">Avatar URL<input name="avatar_path" value="{{ old('avatar_path', $profileRecord->avatar_path) }}" placeholder="https://..."></label>
                <label class="field md:col-span-2">Cover Banner URL<input name="cover_path" value="{{ old('cover_path', $profileRecord->cover_path) }}"></label>
                <label class="field md:col-span-2">About Me<textarea name="bio" rows="4">{{ old('bio', $profileRecord->bio) }}</textarea></label>
            </div>
        </form>

        <div id="skills" class="manager-card">
            <div class="section-title">
                <div>
                    <p class="eyebrow">Skills</p>
                    <h2>Add and update skills</h2>
                </div>
            </div>
            <form class="inline-form" method="POST" action="{{ route('modules.skills.store') }}">
                @csrf
                <label class="field">Skill<input name="name" placeholder="Laravel" required></label>
                <label class="field">Category<input name="category" placeholder="Backend" required></label>
                <label class="field">Status
                    <select name="status" required>
                        <option value="completed">Completed</option>
                        <option value="in_progress">In Progress</option>
                    </select>
                </label>
                <label class="field">Level<input type="number" name="level" min="0" max="100" value="80" required></label>
                <label class="field">Order<input type="number" name="sort_order" min="0" value="0"></label>
                <label class="field wide">Experience Level<input name="experience_level" placeholder="I have experience working on live projects."></label>
                <label class="field">Certification URL<input name="certification_url" placeholder="https://..."></label>
                <label class="field">Project URL<input name="project_url" placeholder="https://..."></label>
                <button class="button-primary" type="submit">Add Skill</button>
            </form>

            <div class="module-table-card mt-5">
                <div class="module-table-scroll">
                    <table class="module-table">
                        <thead>
                            <tr>
                                <th>Skill</th>
                                <th>Status</th>
                                <th>Experience Level</th>
                                <th>Date Added</th>
                                <th>Last Updated</th>
                                <th>Certifications</th>
                                <th>Project Links</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($skills as $skill)
                                <tr>
                                    <td class="font-semibold text-slate-900 dark:text-white">{{ $skill->name }}</td>
                                    <td><span class="status-pill {{ $skill->status === 'completed' ? 'completed' : 'in-progress' }}">{{ $skill->status === 'completed' ? 'Completed' : 'In Progress' }}</span></td>
                                    <td>{{ $skill->experience_level ?: '—' }}</td>
                                    <td>{{ $skill->created_at ? \Illuminate\Support\Carbon::parse($skill->created_at)->toDateString() : '—' }}</td>
                                    <td>{{ $skill->updated_at ? \Illuminate\Support\Carbon::parse($skill->updated_at)->toDateString() : '—' }}</td>
                                    <td>
                                        @if ($skill->certification_url)
                                            <a class="link-action" href="{{ $skill->certification_url }}" target="_blank" rel="noopener">Open link</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        @if ($skill->project_url)
                                            <a class="link-action" href="{{ $skill->project_url }}" target="_blank" rel="noopener">Open link</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <details>
                                            <summary class="button-secondary cursor-pointer">Edit</summary>
                                            <form class="mt-3 min-w-[520px]" method="POST" action="{{ route('modules.skills.update', $skill->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <div class="form-grid compact">
                                                    <label class="field">Skill<input name="name" value="{{ $skill->name }}" required></label>
                                                    <label class="field">Category<input name="category" value="{{ $skill->category }}" required></label>
                                                    <label class="field">Status
                                                        <select name="status" required>
                                                            <option value="completed" @selected($skill->status === 'completed')>Completed</option>
                                                            <option value="in_progress" @selected($skill->status === 'in_progress')>In Progress</option>
                                                        </select>
                                                    </label>
                                                    <label class="field">Level<input type="number" name="level" min="0" max="100" value="{{ $skill->level }}" required></label>
                                                    <label class="field">Order<input type="number" name="sort_order" min="0" value="{{ $skill->sort_order }}"></label>
                                                    <label class="field md:col-span-2">Experience Level<input name="experience_level" value="{{ $skill->experience_level }}"></label>
                                                    <label class="field">Certification URL<input name="certification_url" value="{{ $skill->certification_url }}"></label>
                                                    <label class="field">Project URL<input name="project_url" value="{{ $skill->project_url }}"></label>
                                                </div>
                                                <div class="record-actions">
                                                    <button class="button-secondary" type="submit">Update</button>
                                                </div>
                                            </form>
                                            <form class="mt-2" method="POST" action="{{ route('modules.skills.destroy', $skill->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="button-danger" type="submit">Delete</button>
                                            </form>
                                        </details>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8">No skills yet. Add your first skill above.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-dashboard-layout>
