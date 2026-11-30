@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'required' => false,
    'inline' => false,
    'wrapsControl' => true,
])

<div data-ui-field {{ $attributes->class('mb-2') }}>
    <{{ $wrapsControl ? 'label' : 'div' }} @class(['flex flex-col', 'flex-row-reverse justify-end items-center gap-2' => $inline])>
        @if ($label)
            <span class="font-medium text-black dark:text-white">
                {{ $label }}
                @if ($required)
                    <span class="text-red-600 dark:text-red-400">*</span>
                @endif
            </span>
        @endif

        {{ $slot }}
    </{{ $wrapsControl ? 'label' : 'div' }}>

    @if ($help)
        <p class="text-[13px] leading-[18px] mt-1 flex flex-row gap-1.5 items-center text-gray-600 dark:text-gray-400">
            <x-lucide-info class="size-4 shrink-0" />
            {{ $help }}
        </p>
    @endif

    @if ($name)
        @error($name)
            <p x-data data-ui-error
                x-init="const c = $el.closest('[data-ui-field]')?.querySelector('.ui-control'); if (c && ! matchMedia('(prefers-reduced-motion: reduce)').matches) { c.classList.remove('animate-ui-shake'); void c.offsetWidth; c.classList.add('animate-ui-shake'); c.addEventListener('animationend', () => c.classList.remove('animate-ui-shake'), { once: true }); }"
                class="text-red-600 dark:text-red-400 text-[13px] leading-[18px] mt-1 motion-safe:animate-ui-error-in">{{ $message }}</p>
        @enderror
    @endif
</div>
