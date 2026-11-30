@props(['columns' => []])

<div {{ $attributes->class('overflow-x-auto rounded-xl border border-gray-200 dark:border-zinc-700') }}>
    <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
        <thead class="bg-gray-50 dark:bg-zinc-900">
            <tr>
                @isset($head)
                    {{ $head }}
                @else
                    @foreach ($columns as $column)
                        <x-ui::table.heading>{{ $column }}</x-ui::table.heading>
                    @endforeach
                @endisset
            </tr>
        </thead>
        <tbody class="bg-white dark:bg-zinc-800 divide-y divide-gray-200 dark:divide-zinc-700 [&>tr]:transition-colors [&>tr]:duration-150 motion-reduce:[&>tr]:transition-none [&>tr:hover]:bg-gray-50 dark:[&>tr:hover]:bg-zinc-900">
            {{ $slot }}
        </tbody>
    </table>
    {{ $empty ?? '' }}
</div>
