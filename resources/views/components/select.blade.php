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
    $state = new \JathoSystems\Ui\View\FieldState($attributes, $errors, $name, $label, $help, $__livewire ?? null);
@endphp

<x-ui::field :name="$state->name" :label="$label" :help="$help" :required="$attributes->has('required')" :class="$containerClass" :described-id="$state->id">
    <select
        {{ $attributes->merge([
            'name' => $state->name,
            ...$state->aria(),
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
