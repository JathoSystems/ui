@props([
    'sidebar',
    'header' => null,
    'toasts' => true,
])

{{--
    Admin shell: skip link, sidebar, phone header, main content and toasts. Goes directly inside <body>.

    <x-ui::app>
        <x-slot:sidebar><x-sidebar /></x-slot:sidebar>
        <x-slot:header>Shown next to the menu button on phones</x-slot:header>

        {{ $slot }}
    </x-ui::app>
--}}

<div data-ui-app {{ $attributes->class('relative flex h-dvh overflow-hidden bg-white dark:bg-zinc-800 text-black dark:text-white') }}>
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-100 focus:px-4 focus:py-2 focus:rounded-md focus:bg-white focus:text-black dark:focus:bg-zinc-900 dark:focus:text-white">
        {{ __('ui::ui.skip_to_content') }}
    </a>

    {{ $sidebar }}

    <div data-ui-sidebar-scrim aria-hidden="true" class="ui-sidebar-scrim"></div>

    <div data-ui-app-content class="min-w-0 flex-1 overflow-auto p-4">
        <header class="mb-2 flex items-center justify-between gap-2 md:hidden">
            <button type="button" data-ui-sidebar-open aria-controls="ui-sidebar" aria-expanded="false" aria-label="{{ __('ui::ui.open_sidebar') }}"
                class="ui-sidebar-button size-10">
                <x-lucide-menu class="size-5" aria-hidden="true" />
            </button>
            {{ $header }}
        </header>
        <main id="main-content" tabindex="-1" class="outline-none">
            {{ $slot }}
        </main>
    </div>
</div>

@if ($toasts)
    <x-ui::toasts />
@endif
