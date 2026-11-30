@props([
    'title' => null,
    'message' => null,
    'confirmLabel' => null,
    'cancelLabel' => null,
    'color' => 'danger',
    'trigger' => null,
])

@php
    $title ??= __('ui::ui.confirm_title');

    [$tileClasses, $icon] = match ($color) {
        'primary' => ['bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-400', 'info'],
        'success' => ['bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400', 'circle-check'],
        'warning' => ['bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400', 'triangle-alert'],
        'danger' => ['bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400', 'triangle-alert'],
        default => ['bg-gray-100 text-gray-700 dark:bg-zinc-700 dark:text-gray-300', 'circle-help'],
    };
@endphp

<x-ui::modal :title="$title" class="max-w-md">
    <x-slot:trigger>{{ $trigger }}</x-slot:trigger>

    <x-slot:header>
        <div class="flex items-start gap-3.5 px-5 pt-5">
            <span aria-hidden="true" class="grid size-10 shrink-0 place-items-center rounded-xl {{ $tileClasses }}">
                <x-dynamic-component :component="'lucide-'.$icon" class="size-5" />
            </span>
            <div class="min-w-0 pt-1.5">
                <h3 class="text-lg leading-6 font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
                @if ($message)
                    <p class="mt-1 text-sm text-gray-700 dark:text-gray-300">{{ $message }}</p>
                @endif
            </div>
        </div>
    </x-slot:header>

    {{ $slot }}

    <div @class(['flex flex-row justify-end gap-2.5', 'mt-4' => $slot->isNotEmpty()])>
        <x-ui::button @click="closeModal()">
            {{ $cancelLabel ?? __('ui::ui.cancel') }}
        </x-ui::button>
        <x-ui::button :color="$color" @click="closeModal()" :attributes="$attributes">
            {{ $confirmLabel ?? __('ui::ui.confirm') }}
        </x-ui::button>
    </div>
</x-ui::modal>
