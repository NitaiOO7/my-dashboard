@include('modules.partials.status')
<form class="auth-form" method="POST" action="{{ route('register.store') }}">
    @csrf
    <label class="field">Name<input name="name" value="{{ old('name') }}" required autofocus></label>
    <label class="field">Email<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label class="field">Password<input type="password" name="password" required></label>
    <label class="field">Confirm Password<input type="password" name="password_confirmation" required></label>
    <button class="button-primary auth-submit" type="submit">Create Account</button>
    <div class="auth-form-footer">
        <span>Already have an account?</span>
        <a class="auth-link" href="{{ route('login') }}">Log in</a>
    </div>
</form>
