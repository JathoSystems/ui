@props([
    'sortable' => false,
    'direction' => null,
])

{{--
    <x-ui::table.heading sortable :direction="$sortBy === 'name' ? $sortDirection : null" wire:click="sort('name')">Naam</x-ui::table.heading>
--}}
<th scope="col"
    @if ($sortable) aria-sort="{{ match ($direction) { 'asc' => 'ascending', 'desc' => 'descending', default => 'none' } }}" @endif
    {{ $attributes->only('class')->class('px-4 py-3 text-left text-xs font-medium whitespace-nowrap uppercase tracking-wider text-gray-600 dark:text-gray-400') }}>
    @if ($sortable)
        <button type="button" {{ $attributes->except('class')->class('group -mx-2 -my-1.5 inline-flex items-center gap-1.5 rounded-md px-2 py-1.5 uppercase tracking-wider cursor-pointer transition-colors duration-150 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-zinc-800 outline-none focus-visible:ring-2 focus-visible:ring-blue-500') }}>
            {{ $slot }}
            {{-- Always in the DOM, so Livewire animates the change --}}
            <x-lucide-chevron-up @class([
                'size-3.5 transition-[rotate,opacity] duration-300 ease-spring motion-reduce:transition-none',
                'rotate-180' => $direction === 'desc',
                'opacity-0 group-hover:opacity-50 group-focus-visible:opacity-50' => ! in_array($direction, ['asc', 'desc'], true),
            ]) aria-hidden="true" />
            @if ($direction === 'asc')
                <span class="sr-only">{{ __('ui::ui.sort_ascending') }}</span>
            @elseif ($direction === 'desc')
                <span class="sr-only">{{ __('ui::ui.sort_descending') }}</span>
            @endif
        </button>
    @else
        {{ $slot }}
    @endif
</th>
