<section class="module-page">
    <div class="page-header">
        <div>
            <p class="eyebrow">Dashboard module</p>
            <h1>{{ $title }}</h1>
            <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">{{ $description }}</p>
        </div>
        <a class="button-primary" href="{{ route('dashboard') }}">Back to dashboard</a>
    </div>
    <div class="module-table-card">
        <div class="module-table-scroll">
            <table class="module-table">
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cards as [$heading, $body])
                        <tr>
                            <td class="font-semibold text-slate-900 dark:text-white">{{ $heading }}</td>
                            <td>{{ $body }}</td>
                            <td><span class="status-pill in-progress">Ready</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
