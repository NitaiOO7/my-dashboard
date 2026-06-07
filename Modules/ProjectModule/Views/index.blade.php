<x-dashboard-layout title="{{ $title }}">
    <section class="module-page">
        @include('modules.partials.status')

        <div class="page-header">
            <div>
                <p class="eyebrow">Project module</p>
                <h1>Project Showcase</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Add projects with tech stack, GitHub link, live demo, image URL, status, and completion progress.</p>
            </div>
            <a class="button-primary" href="#add-project">Add Project</a>
        </div>

        <form id="add-project" class="manager-card" method="POST" action="{{ route('modules.projects.store') }}">
            @csrf
            <div class="section-title">
                <div>
                    <p class="eyebrow">New project</p>
                    <h2>Add project</h2>
                </div>
                <button class="button-primary" type="submit">Save Project</button>
            </div>
            <div class="form-grid">
                <label class="field">Title<input name="title" placeholder="Personal Dashboard" required></label>
                <label class="field">Status<input name="status" value="active" required></label>
                <label class="field md:col-span-2">Description<textarea name="description" rows="3" placeholder="What this project does"></textarea></label>
                <label class="field">Tech Stack<input name="tech_stack" placeholder="Laravel, MySQL, Tailwind"></label>
                <label class="field">Completion %<input type="number" name="completion" min="0" max="100" value="80" required></label>
                <label class="field">Image URL<input name="image_path" placeholder="https://..."></label>
                <label class="field">GitHub URL<input name="github_url" placeholder="https://github.com/..."></label>
                <label class="field">Live Demo URL<input name="demo_url" placeholder="https://..."></label>
            </div>
        </form>

        <div class="records-grid">
            @forelse ($projects as $project)
                @php $stack = implode(', ', json_decode($project->tech_stack ?? '[]', true) ?: []); @endphp
                <article class="record-card">
                    <form method="POST" action="{{ route('modules.projects.update', $project->id) }}">
                        @csrf
                        @method('PATCH')
                        <div class="form-grid compact">
                            <label class="field">Title<input name="title" value="{{ $project->title }}" required></label>
                            <label class="field">Status<input name="status" value="{{ $project->status }}" required></label>
                            <label class="field md:col-span-2">Description<textarea name="description" rows="3">{{ $project->description }}</textarea></label>
                            <label class="field">Tech Stack<input name="tech_stack" value="{{ $stack }}"></label>
                            <label class="field">Completion %<input type="number" name="completion" min="0" max="100" value="{{ $project->completion }}" required></label>
                            <label class="field">Image URL<input name="image_path" value="{{ $project->image_path }}"></label>
                            <label class="field">GitHub URL<input name="github_url" value="{{ $project->github_url }}"></label>
                            <label class="field">Live Demo URL<input name="demo_url" value="{{ $project->demo_url }}"></label>
                        </div>
                        <div class="record-actions">
                            <button class="button-secondary" type="submit">Update Project</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('modules.projects.destroy', $project->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button-danger" type="submit">Delete Project</button>
                    </form>
                </article>
            @empty
                <p class="empty-state">No projects yet. Use the add form above.</p>
            @endforelse
        </div>
    </section>
</x-dashboard-layout>
