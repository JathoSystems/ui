@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'containerClass' => '',
])

@php
    $name ??= $attributes->wire('model')->value() ?: null;
    $hasError = $name && $errors->has($name);
@endphp

<x-ui::field :name="$name" :label="$label" :help="$help" :required="$attributes->has('required')" :class="$containerClass">
    <textarea
        {{ $attributes->merge([
            'name' => $name,
            'rows' => 4,
            'aria-invalid' => $hasError ? 'true' : null,
        ])->class([
            'ui-control mt-1 py-2',
        ]) }}>{{ $slot }}</textarea>
</x-ui::field>
