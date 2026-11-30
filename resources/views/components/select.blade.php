@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'options' => [],
    'placeholder' => null,
    'value' => null,
    'containerClass' => '',
])

@php
    $name ??= $attributes->wire('model')->value() ?: null;
    $hasError = $name && $errors->has($name);
@endphp

<x-ui::field :name="$name" :label="$label" :help="$help" :required="$attributes->has('required')" :class="$containerClass">
    <select
        {{ $attributes->merge([
            'name' => $name,
            'aria-invalid' => $hasError ? 'true' : null,
        ])->class([
            'ui-control mt-1 h-[42px] pr-8 cursor-pointer',
        ]) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($value !== null && (string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
        {{ $slot }}
    </select>
</x-ui::field>
