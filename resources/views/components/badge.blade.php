@props([
    'color' => 'gray',
    'icon' => null,
    'dot' => true,
    'pulse' => false,
])

@php
    $colorClass = match ($color) {
        'blue', 'green', 'yellow', 'red' => "badge-{$color}",
        default => 'badge-gray',
    };
@endphp

<span {{ $attributes->class(['badge', $colorClass]) }}>
    @if ($icon)
        <x-dynamic-component :component="'lucide-'.$icon" class="size-3" />
    @elseif ($dot || $pulse)
        <span aria-hidden="true" class="relative size-[7px] shrink-0 rounded-full bg-current">
            @if ($pulse)
                <span class="absolute inset-0 rounded-full bg-current animate-ping motion-reduce:animate-none"></span>
            @endif
        </span>
    @endif
    {{ $slot }}
</span>
