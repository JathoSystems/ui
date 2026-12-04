@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'containerClass' => '',
])

@php
    $name ??= $attributes->wire('model')->value() ?: null;
    $hasError = $name && $errors->has($name);
    $fieldKey = $attributes->get('id') ?? $name ?? $label;
    $describedId = $fieldKey ? 'ui-field-'.md5($fieldKey.'|'.(isset($__livewire) ? $__livewire->getId() : '')) : null;
    $describedBy = $describedId ? trim(($help ? "{$describedId}-help " : '').($hasError ? "{$describedId}-error" : '')) : '';
@endphp

<x-ui::field :name="$name" :label="$label" :help="$help" :required="$attributes->has('required')" :class="$containerClass" :described-id="$describedId">
    <textarea
        {{ $attributes->merge([
            'name' => $name,
            'rows' => 4,
            'aria-invalid' => $hasError ? 'true' : null,
            'aria-describedby' => $describedBy ?: null,
        ])->class([
            'ui-control mt-1 py-2',
        ]) }}>{{ $slot }}</textarea>
</x-ui::field>
