@props([
    'href',
    'item' => null,
    'sortable' => false,
    'current' => false,
    'meta' => null,
])

<li @if ($sortable) wire:sort:item="{{ $item }}" @endif {{ $attributes->only('wire:key')->class('ui-nav-tree-item') }}>
    @if ($sortable)
        <x-ui::sortable.handle class="ui-nav-tree-handle">
            <x-lucide-grip-vertical class="size-3.5" aria-hidden="true" />
        </x-ui::sortable.handle>
    @endif
    <a href="{{ $href }}" @if ($current) aria-current="page" @endif {{ $attributes->except('wire:key')->class('min-w-0 flex-1 truncate rounded-md px-1.5 py-1') }}>{{ $slot }}</a>
    @if ($meta !== null)
        <span class="ui-nav-tree-meta">{{ $meta }}</span>
    @endif
</li>
