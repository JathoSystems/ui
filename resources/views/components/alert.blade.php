@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
])

@php
    [$variantClasses, $icon] = match ($variant) {
        'success' => ['bg-green-50 border-green-300 text-green-800 dark:bg-green-900/20 dark:border-green-800 dark:text-green-300', 'circle-check'],
        'warning' => ['bg-yellow-50 border-yellow-300 text-yellow-800 dark:bg-yellow-900/20 dark:border-yellow-800 dark:text-yellow-300', 'triangle-alert'],
        'error' => ['bg-red-50 border-red-300 text-red-800 dark:bg-red-900/20 dark:border-red-800 dark:text-red-300', 'circle-x'],
        default => ['bg-blue-50 border-blue-300 text-blue-800 dark:bg-blue-900/20 dark:border-blue-800 dark:text-blue-300', 'info'],
    };
@endphp

<div
    role="{{ $variant === 'error' ? 'alert' : 'status' }}"
    @if ($dismissible)
        x-data="{ visible: true }" x-show="visible"
        x-transition:leave="transition duration-[220ms] ease-out motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 translate-x-0 scale-100"
        x-transition:leave-end="opacity-0 translate-x-4 scale-[.98]"
    @endif
    {{ $attributes->class(['flex items-start gap-3 rounded-[10px] border px-3.5 py-3 text-sm motion-safe:animate-ui-fade-down', $variantClasses]) }}
>
    <x-dynamic-component :component="'lucide-'.$icon" class="size-5 shrink-0 mt-px" />

    <div class="flex-1 min-w-0">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div>{{ $slot }}</div>
    </div>

    @if ($dismissible)
        <button type="button" @click="visible = false" aria-label="{{ __('ui::ui.close') }}"
            class="-my-1 -mr-1.5 grid size-7 shrink-0 place-items-center rounded-[7px] opacity-70 hover:opacity-100 hover:bg-current/12 active:scale-[.88] transition-[opacity,background-color,transform] duration-150 motion-reduce:transition-none cursor-pointer outline-none focus-visible:ring-2 focus-visible:ring-current">
            <x-lucide-x class="size-4" />
        </button>
    @endif
</div>
