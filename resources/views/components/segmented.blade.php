@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'options' => [],
    'containerClass' => '',
    'size' => 'md',
    'fill' => false,
    'ariaLabel' => null,
])

{{--
    <x-ui::segmented label="Columns" wire:model.live="settings.columns" :options="[2 => '2', 3 => '3', 4 => '4']" />
--}}

@php
    $name ??= $attributes->wire('model')->value() ?: null;
    $wireModel = $attributes->wire('model')->value() ?: null;
    $radioName = $name ?? 'segmented-'.uniqid();
    $groupLabel = $label ?? $ariaLabel;
    $hasError = $name && $errors->has($name);
    $fieldKey = $attributes->get('id') ?? $name ?? $label;
    $describedId = $fieldKey ? 'ui-field-'.md5($fieldKey.'|'.(isset($__livewire) ? $__livewire->getId() : '')) : null;
    $describedBy = $describedId ? trim(($help ? "{$describedId}-help " : '').($hasError ? "{$describedId}-error" : '')) : '';

    $optionSize = match ($size) {
        'lg' => 'px-4 py-2.5 text-sm',
        default => 'px-3 py-1.5 text-sm',
    };
@endphp

<x-ui::field :name="$name" :label="$label" :help="$help" :class="$containerClass" :wraps-control="false" :described-id="$describedId">
    <div role="radiogroup" @if ($groupLabel) aria-label="{{ $groupLabel }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        x-data="{
            thumb: null,
            animate: false,
            sync() {
                const option = this.$el.querySelector('input:checked')?.closest('label');
                this.thumb = option ? { x: option.offsetLeft, y: option.offsetTop, w: option.offsetWidth, h: option.offsetHeight } : null;
            },
        }"
        x-init="sync(); new ResizeObserver(() => sync()).observe($el); setTimeout(() => animate = true, 50)"
        x-on:change="sync()"
        {{-- A value set by the server checks another option without a change event: follow the bound value too. --}}
        @if ($wireModel) x-effect="$wire.$get(@js($wireModel)); $nextTick(() => sync())" @endif
        @class([
            'relative mt-1 rounded-[10px] border border-gray-200 dark:border-zinc-700 bg-gray-100 dark:bg-zinc-900 p-1 gap-0.5',
            'inline-flex w-fit flex-wrap' => ! $fill,
            'grid w-full grid-flow-col auto-cols-fr' => $fill,
        ])>
        {{-- Sliding thumb behind the checked option --}}
        <span aria-hidden="true" x-show="thumb"
            :style="thumb && `transform: translate(${thumb.x}px, ${thumb.y}px); width: ${thumb.w}px; height: ${thumb.h}px`"
            :class="animate && 'transition-[transform,width,height] duration-[420ms] ease-spring motion-reduce:transition-none'"
            class="pointer-events-none absolute top-0 left-0 rounded-[7px] bg-white dark:bg-zinc-700 shadow-[0_6px_16px_-6px_rgb(15_23_42/.18),0_2px_4px_rgb(15_23_42/.06)] dark:shadow-[0_2px_4px_rgb(0_0_0/.4)]"
            style="display: none;"></span>
        @foreach ($options as $optionValue => $optionLabel)
            <label class="relative cursor-pointer">
                <input type="radio" name="{{ $radioName }}" value="{{ $optionValue }}"
                    {{ $attributes->whereStartsWith('wire:model') }}
                    {{ $attributes->only(['disabled']) }}
                    class="peer sr-only">
                <span @class([
                    'relative block rounded-[7px] font-medium text-gray-600 dark:text-zinc-400 hover:text-gray-900 dark:hover:text-white peer-checked:text-gray-900 dark:peer-checked:text-white transition-colors duration-200 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500 peer-disabled:cursor-not-allowed peer-disabled:opacity-50',
                    $optionSize,
                    'text-center truncate' => $fill,
                ])>
                    {{ $optionLabel }}
                </span>
            </label>
        @endforeach
    </div>
</x-ui::field>
