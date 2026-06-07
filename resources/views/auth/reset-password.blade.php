@include('auth.partials.shell', [
    'title' => 'Reset password',
    'heading' => 'Create a new password',
    'subheading' => 'Choose a secure password for your dashboard account.',
    'slot' => view('auth.partials.reset-password-form', ['token' => $token, 'email' => $email])->render(),
])
