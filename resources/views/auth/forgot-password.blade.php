@include('auth.partials.shell', [
    'title' => 'Forgot password',
    'heading' => 'Reset your password',
    'subheading' => 'Enter your account email and we will send a reset link.',
    'slot' => view('auth.partials.forgot-password-form')->render(),
])
