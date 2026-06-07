@props(['profile' => [], 'title' => null])

@include('layouts.dashboard', ['profile' => $profile, 'title' => $title, 'slot' => $slot])
