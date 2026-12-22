@props([
    'name' => null,
    'label' => null,
    'type' => 'text',
    'help' => null,
    'containerClass' => '',
    'inputContainerClass' => '',
])

@php
    $state = new \JathoSystems\Ui\View\FieldState($attributes, $errors, $name, $label, $help, $__livewire ?? null);
@endphp

<x-ui::field :name="$state->name" :label="$label" :help="$help" :required="$attributes->has('required')" :class="$containerClass" :described-id="$state->id">
    <div @class([$inputContainerClass, 'mt-1'])>
        <input type="{{ $type }}"
            {{ $attributes->merge([
                'name' => $state->name,
                'step' => $type === 'number' ? 'any' : null,
                ...$state->aria(),
            ])->class([
                'ui-control h-[42px]',
            ]) }}>

        {{ $slot }}
    </div>
</x-ui::field>
