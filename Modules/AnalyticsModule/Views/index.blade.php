<x-dashboard-layout title="{{ $title }}">
    @include('modules.partials.module-page', ['title' => $title, 'description' => $description, 'cards' => $cards])
</x-dashboard-layout>
