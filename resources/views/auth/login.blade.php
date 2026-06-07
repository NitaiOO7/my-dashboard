@include('auth.partials.shell', [
    'title' => 'Log in',
    'heading' => 'Welcome back',
    'subheading' => 'Log in to manage your personal dashboard.',
    'slot' => view('auth.partials.login-form')->render(),
])
