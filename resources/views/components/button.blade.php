@props([
    'color' => 'secondary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'navigate' => false,
    'ripple' => true,
])

@php
    $colorClasses = match ($color) {
        'primary' => 'bg-blue-600 hover:bg-blue-700 text-white',
        'danger' => 'bg-red-600 hover:bg-red-700 text-white',
        'warning' => 'bg-yellow-400 hover:bg-yellow-500 text-yellow-900',
        'success' => 'bg-green-700 hover:bg-green-800 text-white',
        'neutral' => 'bg-gray-500 hover:bg-gray-600 text-white',
        'ghost' => 'bg-transparent hover:bg-gray-200 dark:hover:bg-zinc-950 shadow-none inset-shadow-none hover:shadow-none',
        default => 'bg-white dark:bg-zinc-800 border-gray-300 dark:border-zinc-600 hover:bg-gray-50 dark:hover:bg-zinc-900',
    };

    $sizeClasses = match ($size) {
        'sm' => 'min-h-8 px-3 text-[13px] rounded-[7px]',
        'lg' => 'min-h-12 px-[22px] text-[15px] rounded-[10px]',
        default => '',
    };

    $classes = "btn-base {$colorClasses} {$sizeClasses} disabled:opacity-60 disabled:cursor-not-allowed data-loading:opacity-75 data-loading:pointer-events-none";

    $showSpinner = ! $href && $type === 'submit';
    // Inside Livewire the slot starts with comment markers.
    $hasLeadingIcon = $showSpinner && preg_match('/^(?:\s|<!--.*?-->)*<svg/s', (string) $slot) === 1;

    $rippleAttributes = [];
    if ($ripple) {
        $rippleAttributes['x-on:pointerdown'] = "if (\$event.button === 0) { const r = \$el.getBoundingClientRect(); const s = document.createElement('span'); s.className = 'ui-ripple'; s.style.left = (\$event.clientX - r.left) + 'px'; s.style.top = (\$event.clientY - r.top) + 'px'; \$el.appendChild(s); s.addEventListener('animationend', () => s.remove()); }";
        if (! $attributes->has('x-data')) {
            $rippleAttributes['x-data'] = '';
        }
    }
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($navigate) wire:navigate @endif {{ $attributes->merge($rippleAttributes)->class($classes) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge($rippleAttributes)->class($classes) }}>
        @if ($showSpinner)
            <x-lucide-loader-circle :class="'ui-btn-spinner size-4 shrink-0 animate-spin motion-reduce:animate-none'.($hasLeadingIcon ? ' ui-btn-spinner-replace' : '')" aria-hidden="true" />
        @endif
        {{ $slot }}
    </button>
@endif
