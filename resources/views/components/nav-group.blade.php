@php $own = $foldable ?? null; @endphp
@aware(['foldable' => null])
@props([
    'heading',
    'foldKey' => null,
    'foldable' => false,
])

{{-- With `foldable` (here or on <x-ui::sidebar>) the heading opens and closes the group. --}}

@php
    // The value given here wins over the sidebar's.
    $foldable = $own ?? $foldable;
    $foldKey ??= \Illuminate\Support\Str::slug(strip_tags((string) $heading));
@endphp

@if ($foldable)
    <div data-ui-nav-group="{{ $foldKey }}" {{ $attributes }}>
        <button type="button" data-ui-fold aria-expanded="true" class="ui-nav-heading">
            <span>{{ $heading }}</span>
            <x-lucide-chevron-right class="size-3.5" aria-hidden="true" />
        </button>
        <div class="ui-fold"><div data-ui-nav-items>{{ $slot }}</div></div>
    </div>
@else
    <div data-ui-nav-group="{{ $foldKey }}" {{ $attributes->class(['flex flex-col gap-2']) }}>
        <div class="ui-nav-heading-text text-sm mt-2 text-gray-700 dark:text-gray-300">
            {{ $heading }}
        </div>

        {{ $slot }}
    </div>
@endif
