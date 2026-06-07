@include('modules.partials.status')
<form class="auth-form" method="POST" action="{{ route('login.store') }}">
    @csrf
    <label class="field">Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label class="field">Password<input type="password" name="password" required></label>
    <div class="auth-options">
        <label class="auth-check"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <a class="auth-link" href="{{ route('password.request') }}">Forgot password?</a>
    </div>
    <button class="button-primary auth-submit" type="submit">Log in</button>
    <div class="auth-form-footer">
        <span>New here?</span>
        <a class="auth-link" href="{{ route('register') }}">Create a new account</a>
    </div>
</form>
