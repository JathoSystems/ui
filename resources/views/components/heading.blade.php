@props(['title' => ''])

{{-- Bleeds into the padding of <x-ui::app>, so nothing scrolls past beside it. --}}
<div {{ $attributes->class('flex flex-1 justify-center sticky -top-4 z-5 -mx-4 px-4 pt-4 pb-2 mb-2 mt-2 md:-mt-4 bg-white dark:bg-zinc-800 border-b border-gray-200 dark:border-zinc-700') }}>
    <div class="flex gap-3 flex-row justify-between items-center flex-1 max-w-6xl">
        <div class="flex justify-center flex-col gap-2 flex-1 min-w-0">
            <h1 class="text-xl leading-10 font-bold text-black dark:text-white truncate">
                {{ $title }}
            </h1>
            {{ $slot }}
        </div>
        @isset($actions)
            <div class="flex items-center justify-end gap-2 flex-wrap">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
