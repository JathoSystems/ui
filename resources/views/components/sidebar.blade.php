@props([
    'home' => '/',
    'logo' => null,
    'footer' => null,
    'label' => null,
    'searchable' => true,
    'resizable' => true,
    'pinnable' => false,
    'foldable' => false,
])

{{--
    Floating sidebar for <x-ui::app>. Collapses to an icon rail, slides open when the pointer rests on the rail,
    and becomes a drawer on phones. `pinnable` and `foldable` apply to every item and group inside it.
    Width, pins, folded groups and the collapsed state are kept in the browser.

    <x-ui::sidebar :home="route('dashboard')" pinnable foldable>
        <x-slot:logo><x-app-logo /></x-slot:logo>

        <x-ui::nav-group :heading="__('General')">
            <x-ui::nav-item icon="house" route="dashboard">{{ __('Dashboard') }}</x-ui::nav-item>
        </x-ui::nav-group>

        <x-slot:footer><x-ui::user-menu ... /></x-slot:footer>
    </x-ui::sidebar>
--}}

<aside id="ui-sidebar" data-ui-sidebar aria-label="{{ $label ?? __('ui::ui.sidebar') }}" {{ $attributes->class('ui-sidebar') }}>
    <div class="ui-sidebar-panel">
        <div class="ui-sidebar-head">
            <a href="{{ $home }}" class="ui-sidebar-logo">{{ $logo ?? config('app.name') }}</a>
            <button type="button" data-ui-sidebar-toggle aria-controls="ui-sidebar" aria-expanded="true"
                aria-label="{{ __('ui::ui.close_sidebar') }}" data-label-open="{{ __('ui::ui.open_sidebar') }}" data-label-close="{{ __('ui::ui.close_sidebar') }}"
                class="ui-sidebar-button">
                <x-lucide-chevrons-left class="size-5" aria-hidden="true" />
            </button>
        </div>

        @if ($searchable)
            <div class="ui-sidebar-find">
                <x-lucide-search class="size-5" aria-hidden="true" />
                <input type="search" data-ui-sidebar-find autocomplete="off" placeholder="{{ __('ui::ui.find') }}" aria-label="{{ __('ui::ui.find_in_menu') }}">
                <kbd aria-hidden="true">/</kbd>
            </div>
        @endif

        <nav data-ui-sidebar-nav aria-label="{{ __('ui::ui.menu') }}" class="ui-sidebar-nav">
            <span data-ui-sidebar-pill aria-hidden="true" class="ui-sidebar-pill"></span>

            @if ($pinnable)
                <div data-ui-sidebar-pinned hidden class="mb-1.5 border-b border-gray-300 dark:border-zinc-700 pb-1.5">
                    <x-ui::nav-group :heading="__('ui::ui.pinned')" fold-key="pinned" :foldable="$foldable" />
                </div>
            @endif

            {{ $slot }}

            <p data-ui-sidebar-empty role="status" class="px-2 py-3 text-sm text-gray-600 dark:text-gray-400"></p>
        </nav>

        @if ($footer)
            <div class="ui-sidebar-foot">{{ $footer }}</div>
        @endif

        @if ($resizable)
            <div data-ui-sidebar-resize role="separator" tabindex="0" aria-orientation="vertical" aria-controls="ui-sidebar"
                aria-label="{{ __('ui::ui.resize_sidebar') }}" aria-valuemin="208" aria-valuemax="380" aria-valuenow="264" class="ui-sidebar-resize"></div>
        @endif
    </div>

    @include('ui::partials.sidebar-script')
</aside>
