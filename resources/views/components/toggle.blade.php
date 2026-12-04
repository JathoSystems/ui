@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'containerClass' => '',
])

@php
    $name ??= $attributes->wire('model')->value() ?: null;
    $isLivewire = $attributes->wire('model')->value() !== null;
    $hasError = $name && $errors->has($name);
    $fieldKey = $attributes->get('id') ?? $name ?? $label;
    $describedId = $fieldKey ? 'ui-field-'.md5($fieldKey.'|'.(isset($__livewire) ? $__livewire->getId() : '')) : null;
    $describedBy = $describedId ? trim(($help ? "{$describedId}-help " : '').($hasError ? "{$describedId}-error" : '')) : '';
@endphp

<x-ui::field :name="$name" :label="$label" :help="$help" :class="$containerClass" :described-id="$describedId" inline>
    @if (! $isLivewire && $name)
        <input type="hidden" name="{{ $name }}" value="0">
    @endif
    <span class="ui-toggle relative inline-flex shrink-0 items-center">
        <input type="checkbox" role="switch"
            {{ $attributes->merge([
                'name' => $name,
                'value' => '1',
                'aria-invalid' => $hasError ? 'true' : null,
                'aria-describedby' => $describedBy ?: null,
            ])->class('peer sr-only') }}>
        <span aria-hidden="true" class="ui-toggle-track">
            <span class="ui-toggle-knob"></span>
        </span>
    </span>
</x-ui::field>
