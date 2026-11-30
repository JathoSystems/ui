@props([
    'value' => null,
    'max' => 100,
    'label' => null,
])

{{--
    Determinate:   <x-ui::progress :value="$uploaded" :max="$total" label="Uploading" />
    Indeterminate: <x-ui::progress label="Loading" />
--}}

@php
    $indeterminate = $value === null;
    $percent = $indeterminate || $max <= 0 ? 0 : max(0, min(100, $value / $max * 100));
@endphp

<div role="progressbar"
    aria-label="{{ $label ?? __('ui::ui.loading') }}"
    aria-valuemin="0"
    aria-valuemax="{{ $max }}"
    @unless ($indeterminate) aria-valuenow="{{ $value }}" @endunless
    {{ $attributes->class('relative h-1.5 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-zinc-700') }}>
    @if ($indeterminate)
        <span class="absolute inset-y-0 w-2/5 rounded-full bg-blue-600 dark:bg-blue-500 motion-safe:animate-ui-indeterminate motion-reduce:w-full motion-reduce:opacity-60"></span>
    @else
        <span class="block h-full rounded-full bg-blue-600 dark:bg-blue-500 transition-[width] duration-500 ease-out motion-reduce:transition-none"
            style="width: {{ $percent }}%"></span>
    @endif
</div>
