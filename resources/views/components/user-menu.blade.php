@props([
    'name',
    'email' => null,
    'initials' => null,
])

{{--
    Signed-in user with a menu. The slot holds the menu's links and buttons.

    <x-ui::user-menu :name="$user->name" :email="$user->email" :initials="$user->initials()">
        <x-ui::button color="ghost" :href="route('settings.profile')" class="w-full justify-start">Profile</x-ui::button>
    </x-ui::user-menu>
--}}

@php
    $initials ??= collect(preg_split('/\s+/', trim($name)))->filter()->take(2)->map(fn (string $part): string => mb_substr($part, 0, 1))->implode('');
@endphp

<x-ui::dropdown {{ $attributes->class('w-56') }}>
    <x-slot:trigger>
        <button type="button" aria-expanded="false"
            class="ui-user-menu flex w-full items-center gap-2 rounded-lg p-1 text-start text-sm cursor-pointer transition-colors duration-150 hover:bg-black/10 dark:hover:bg-white/10 outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
            <span class="grid size-9 shrink-0 place-items-center rounded-md bg-gray-600 dark:bg-zinc-600 font-medium text-white" aria-hidden="true">{{ $initials }}</span>
            <span class="ui-user-menu-text grid min-w-0 flex-1 leading-tight">
                <span class="truncate font-semibold">{{ $name }}</span>
                @if ($email)
                    <span class="truncate text-xs">{{ $email }}</span>
                @endif
            </span>
            <x-lucide-chevrons-up-down class="ui-user-menu-icon size-5 shrink-0 text-gray-600 dark:text-gray-400" aria-hidden="true" />
        </button>
    </x-slot:trigger>

    <div class="flex flex-col gap-1">{{ $slot }}</div>
</x-ui::dropdown>
