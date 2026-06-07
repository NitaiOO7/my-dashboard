@include('auth.partials.shell', [
    'title' => 'Create account',
    'heading' => 'Create your dashboard',
    'subheading' => 'Each account gets its own private profile, projects, skills, links, and cricket dashboard.',
    'slot' => view('auth.partials.register-form')->render(),
])
