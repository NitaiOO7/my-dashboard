<x-birthday-layout :birthday="$birthday" :site="$site" :pageTitle="$pageTitle">
    <section class="px-4 py-12 sm:px-6 lg:py-20">
        <div class="mx-auto max-w-4xl text-center" data-reveal>
            <p class="font-script text-3xl text-pink-600 dark:text-pink-300">{{ $birthday->forever_heading }}</p>
            <div class="mt-6">
                @include('birthday.partials.forever-question', ['birthday' => $birthday, 'choice' => $choice])
            </div>
        </div>
    </section>
</x-birthday-layout>
