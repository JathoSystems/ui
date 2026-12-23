@props(['title' => null, 'subtitle' => null, 'innerClass' => '', 'interactive' => false])

<div {{ $attributes->class([
    'flex flex-col items-start justify-between rounded-xl border border-gray-200 dark:border-zinc-700 divide-y divide-gray-200 dark:divide-zinc-700 bg-white dark:bg-zinc-800 shadow-sm',
    'transition-[translate,box-shadow,border-color] duration-250 ease-out hover:-translate-y-[3px] hover:shadow-xl hover:border-gray-300 dark:hover:border-zinc-600 motion-reduce:transition-none motion-reduce:hover:translate-y-0' => $interactive,
]) }}>
    @if ($title || isset($header))
        <div class="flex items-center px-4 py-3 w-full">
            @if ($title)
                <h2 class="text-lg font-semibold">{{ $title }}</h2>
            @endif
            @if ($subtitle)
                <p class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ $subtitle }}</p>
            @endif
            {{ $header ?? '' }}
        </div>
    @endif
    <div @class(['flex-1 px-4 py-3 w-full', $innerClass])>
        {{ $slot }}
    </div>
    @isset($actions)
        <div class="flex items-center gap-2 px-4 py-3 w-full justify-end">
            {{ $actions }}
        </div>
    @endisset
</div>
