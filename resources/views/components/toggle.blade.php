@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'containerClass' => '',
])

@php
    $state = new \JathoSystems\Ui\View\FieldState($attributes, $errors, $name, $label, $help, $__livewire ?? null);
@endphp

<x-ui::field :name="$state->name" :label="$label" :help="$help" :class="$containerClass" :described-id="$state->id" inline>
    @if ($state->name && ! $attributes->wire('model')->value())
        <input type="hidden" name="{{ $state->name }}" value="0">
    @endif
    <span class="ui-toggle relative inline-flex shrink-0 items-center">
        <input type="checkbox" role="switch"
            {{ $attributes->merge([
                'name' => $state->name,
                'value' => '1',
                ...$state->aria(),
            ])->class('peer sr-only') }}>
        <span aria-hidden="true" class="ui-toggle-track">
            <span class="ui-toggle-knob"></span>
        </span>
    </span>
</x-ui::field>
