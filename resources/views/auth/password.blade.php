<x-dashboard-layout title="Reset Password">
    <section class="module-page">
        @include('modules.partials.status')
        <div class="page-header">
            <div>
                <p class="eyebrow">Account security</p>
                <h1>Reset Password</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500 dark:text-slate-400">Change your password for this dashboard account.</p>
            </div>
        </div>
        <form class="manager-card max-w-2xl" method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PATCH')
            <div class="form-grid !grid-cols-1">
                <label class="field">Current Password<input type="password" name="current_password" required></label>
                <label class="field">New Password<input type="password" name="password" required></label>
                <label class="field">Confirm New Password<input type="password" name="password_confirmation" required></label>
            </div>
            <div class="record-actions">
                <button class="button-primary" type="submit">Update Password</button>
            </div>
        </form>
    </section>
</x-dashboard-layout>
