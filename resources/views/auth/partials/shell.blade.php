<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Nitai OS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-950 antialiased dark:bg-[#0F172A] dark:text-white">
    <main class="auth-page">
        <section class="auth-card">
            <div class="brand-row !mb-6">
                <div class="brand-mark">N</div>
                <div>
                    <p class="brand-title">Nitai OS</p>
                    <p class="brand-subtitle">Multi-user personal dashboard</p>
                </div>
            </div>
            <p class="eyebrow">{{ $title }}</p>
            <h1>{{ $heading }}</h1>
            <p>{{ $subheading }}</p>
            {!! $slot !!}
        </section>
    </main>
</body>
</html>
