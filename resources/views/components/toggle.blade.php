@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'containerClass' => '',
])

@php
    $name ??= $attributes->wire('model')->value() ?: null;
    $isLivewire = $attributes->wire('model')->value() !== null;
@endphp

<x-ui::field :name="$name" :label="$label" :help="$help" :class="$containerClass" inline>
    @if (! $isLivewire && $name)
        <input type="hidden" name="{{ $name }}" value="0">
    @endif
    <span class="ui-toggle relative inline-flex shrink-0 items-center">
        <input type="checkbox" role="switch"
            {{ $attributes->merge(['name' => $name, 'value' => '1'])->class('peer sr-only') }}>
        <span aria-hidden="true" class="ui-toggle-track">
            <span class="ui-toggle-knob"></span>
        </span>
    </span>
</x-ui::field>
