@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'containerClass' => '',
])

@php
    $state = new \JathoSystems\Ui\View\FieldState($attributes, $errors, $name, $label, $help, $__livewire ?? null);
@endphp

<x-ui::field :name="$state->name" :label="$label" :help="$help" :required="$attributes->has('required')" :class="$containerClass" :described-id="$state->id">
    <textarea
        {{ $attributes->merge([
            'name' => $state->name,
            'rows' => 4,
            ...$state->aria(),
        ])->class([
            'ui-control mt-1 py-2',
        ]) }}>{{ $slot }}</textarea>
</x-ui::field>
