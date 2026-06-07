@include('modules.partials.status')
<form class="auth-form" method="POST" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label class="field">Email<input type="email" name="email" value="{{ old('email', $email) }}" required autofocus></label>
    <label class="field">New Password<input type="password" name="password" required></label>
    <label class="field">Confirm Password<input type="password" name="password_confirmation" required></label>
    <button class="button-primary auth-submit" type="submit">Reset Password</button>
    <a class="auth-link" href="{{ route('login') }}">Back to login</a>
</form>
