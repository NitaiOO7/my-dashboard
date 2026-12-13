@props(['pageTitle' => 'Birthday Surprise Admin'])

@include('layouts.admin', [
    'pageTitle' => $pageTitle,
    'slot' => $slot,
])
