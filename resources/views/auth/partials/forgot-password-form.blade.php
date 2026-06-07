@include('modules.partials.status')
<form class="auth-form" method="POST" action="{{ route('password.email') }}">
    @csrf
    <label class="field">Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <button class="button-primary auth-submit" type="submit">Send Reset Link</button>
    <div class="auth-form-footer">
        <a class="auth-link" href="{{ route('login') }}">Back to login</a>
        <a class="auth-link" href="{{ route('register') }}">Create account</a>
    </div>
</form>
