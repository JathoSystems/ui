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
    {{-- Without Livewire, an unchecked box still submits "0" --}}
    @if ($state->name && ! $attributes->wire('model')->value())
        <input type="hidden" name="{{ $state->name }}" value="0">
    @endif
    <span class="ui-checkbox">
        <input type="checkbox"
            {{ $attributes->merge([
                'name' => $state->name,
                'value' => '1',
                ...$state->aria(),
            ])->class('peer sr-only') }}>
        <span aria-hidden="true" class="ui-checkbox-box">
            <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5" /></svg>
        </span>
    </span>
</x-ui::field>
