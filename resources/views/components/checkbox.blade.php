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
    {{-- Without Livewire, an unchecked box still submits "0" --}}
    @if (! $isLivewire && $name)
        <input type="hidden" name="{{ $name }}" value="0">
    @endif
    <span class="ui-checkbox">
        <input type="checkbox"
            {{ $attributes->merge(['name' => $name, 'value' => '1'])->class('peer sr-only') }}>
        <span aria-hidden="true" class="ui-checkbox-box">
            <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5" /></svg>
        </span>
    </span>
</x-ui::field>
