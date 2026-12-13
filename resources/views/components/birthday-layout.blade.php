@props(['birthday', 'site', 'pageTitle' => null])

@include('layouts.birthday', [
    'birthday' => $birthday,
    'site' => $site,
    'pageTitle' => $pageTitle,
    'slot' => $slot,
])
