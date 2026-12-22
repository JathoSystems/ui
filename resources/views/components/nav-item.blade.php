@php $own = $pinnable ?? null; @endphp
@aware(['pinnable' => null])
@props([
    'href' => null,
    'route' => null,
    'active' => null,
    'current' => null,
    'icon' => null,
    'badge' => null,
    'badgeLabel' => null,
    'tree' => null,
    'pinnable' => false,
])

{{--
    <x-ui::nav-item icon="newspaper" route="news.index" active="news.*" :badge="$drafts" :badge-label="__('drafts')">News</x-ui::nav-item>

    `current` wins over `active`, which defaults to the route itself. A `tree` slot adds a list that opens below the item;
    fill it with <x-ui::nav-tree>. An item in a Livewire component of its own needs `pinnable` itself; pinning moves the component.
--}}

@php
    // The value given here wins over the sidebar's.
    $pinnable = $own ?? $pinnable;
    $href ??= $route ? route($route) : '#';
    $current ??= ($active ?? $route) !== null && request()->routeIs($active ?? $route);
    $hasTree = $tree && $tree->hasActualContent();
    $hasRow = $hasTree || $pinnable;
    $treeId = $hasTree ? 'ui-tree-'.md5($href) : null;
@endphp

@if ($hasTree)
    <div data-ui-nav-branch>
@endif
@if ($hasRow)
    <div data-ui-nav-row data-ui-nav-key="{{ $route ?? $href }}" @if ($current) data-current @endif class="ui-nav-row">
@endif

<a href="{{ $href }}" @if ($current) aria-current="page" @endif
    {{ $attributes->class([
        'ui-nav-link flex items-center gap-2 px-2 py-1.5 rounded-md transition-colors duration-200 text-sm text-black dark:text-white hover:bg-gray-100 dark:hover:bg-zinc-800',
        'bg-gray-100 dark:bg-zinc-800' => $current,
    ]) }}>
    @if ($icon)
        <x-dynamic-component :component="'lucide-'.$icon" class="size-5 shrink-0" aria-hidden="true" />
        <span class="ui-nav-label">{{ $slot }}</span>
    @else
        {{ $slot }}
    @endif
    @if ($badge)
        <span class="ui-nav-badge">{{ $badge }}@if ($badgeLabel)<span class="sr-only"> {{ $badgeLabel }}</span>@endif</span>
    @endif
</a>

@if ($hasRow)
        @if ($pinnable)
            <button type="button" data-ui-pin wire:ignore.self aria-pressed="false" class="ui-nav-action"
                aria-label="{{ __('ui::ui.pin') }}: {{ trim(strip_tags((string) $slot)) }}" title="{{ __('ui::ui.pin') }}">
                <x-lucide-pin class="size-4" aria-hidden="true" />
            </button>
        @endif
        @if ($hasTree)
            {{-- The browser decides whether the tree is open; a Livewire render must not reopen it. --}}
            <button type="button" data-ui-tree-toggle wire:ignore.self aria-expanded="true" aria-controls="{{ $treeId }}" class="ui-nav-action"
                aria-label="{{ __('ui::ui.show_items') }}: {{ trim(strip_tags((string) $slot)) }}">
                <x-lucide-chevron-right class="size-4" aria-hidden="true" />
            </button>
        @endif
    </div>
    @if ($hasTree)
        <div id="{{ $treeId }}" data-ui-tree wire:ignore.self class="ui-fold"><div class="ui-nav-tree">{{ $tree }}</div></div>
    </div>
    @endif
@endif
