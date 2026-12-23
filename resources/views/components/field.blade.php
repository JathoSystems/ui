@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'required' => false,
    'inline' => false,
    'wrapsControl' => true,
    'describedId' => null,
])

<div data-ui-field {{ $attributes->class('mb-2') }}>
    <{{ $wrapsControl ? 'label' : 'div' }} @class(['flex flex-col', 'flex-row-reverse justify-end items-center gap-2' => $inline])>
        @if ($label)
            <span class="text-sm font-medium text-black dark:text-white">
                {{ $label }}
                @if ($required)
                    <span class="text-red-600 dark:text-red-400">*</span>
                @endif
            </span>
        @endif

        {{ $slot }}
    </{{ $wrapsControl ? 'label' : 'div' }}>

    @if ($help)
        <p @if ($describedId) id="{{ $describedId }}-help" @endif class="text-[13px] leading-[18px] mt-1 flex flex-row gap-1.5 items-center text-gray-600 dark:text-gray-400">
            <x-lucide-info class="size-4 shrink-0" />
            {{ $help }}
        </p>
    @endif

    @if ($name)
        @error($name)
            <p role="alert" data-ui-error @if ($describedId) id="{{ $describedId }}-error" @endif
                x-data x-init="$nextTick(() => document.activeElement === document.body
                    && ($el.closest('form') ?? document).querySelector('[data-ui-error]') === $el
                    && $el.closest('[data-ui-field]').querySelector(':is(.ui-control, input:not([type=hidden]), select, textarea, button)')?.focus())"
                class="text-red-600 dark:text-red-400 text-[13px] leading-[18px] mt-1 motion-safe:animate-ui-error-in">{{ $message }}</p>
        @enderror
    @endif
</div>
