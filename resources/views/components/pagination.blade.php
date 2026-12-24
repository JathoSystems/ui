@php
    $pageName = $paginator->getPageName();
    $linkClasses = 'btn-base bg-white dark:bg-zinc-800 border-gray-300 dark:border-zinc-600 hover:bg-gray-50 dark:hover:bg-zinc-900';
    $disabledClasses = 'btn-base bg-white dark:bg-zinc-800 border-gray-300 dark:border-zinc-600 opacity-50 cursor-not-allowed hover:translate-y-0 hover:shadow-sm active:scale-100';
    $groupClasses = 'hover:translate-y-0 focus-visible:z-10 -ml-px first:ml-0';
@endphp

{{-- The list scrolls inside <x-ui::app>, so Livewire's own scroll to the top of the window does nothing. --}}
<div x-data="{
    toTop() {
        const list = $el.closest('[wire\\:id]') ?? $el;
        if (list.getBoundingClientRect().top >= 0) return;
        list.style.scrollMarginTop = '5rem';
        list.scrollIntoView({ block: 'start', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    },
}">
    @if ($paginator->hasPages())
        <nav aria-label="{{ __('ui::ui.pagination') }}" class="mt-4">
            <div class="flex justify-between flex-1 sm:hidden">
                @if ($paginator->onFirstPage())
                    <span class="{{ $disabledClasses }}" aria-disabled="true">
                        <x-lucide-arrow-left class="size-5" /> {{ __('ui::ui.previous') }}
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $linkClasses }}"
                        wire:click.prevent="previousPage('{{ $pageName }}')" x-on:click="toTop()">
                        <x-lucide-arrow-left class="size-5" /> {{ __('ui::ui.previous') }}
                    </a>
                @endif

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $linkClasses }}"
                        wire:click.prevent="nextPage('{{ $pageName }}')" x-on:click="toTop()">
                        {{ __('ui::ui.next') }} <x-lucide-arrow-right class="size-5" />
                    </a>
                @else
                    <span class="{{ $disabledClasses }}" aria-disabled="true">
                        {{ __('ui::ui.next') }} <x-lucide-arrow-right class="size-5" />
                    </span>
                @endif
            </div>

            <div class="sm:flex justify-between items-center hidden">
                <div class="text-sm leading-5 text-gray-600 dark:text-gray-400">
                    {{ __('ui::ui.showing') }} <b>{{ $paginator->firstItem() }}</b> {{ __('ui::ui.to') }} <b>{{ $paginator->lastItem() }}</b>
                    {{ __('ui::ui.of') }} <b>{{ $paginator->total() }}</b> {{ __('ui::ui.results') }}
                </div>

                <div class="flex">
                    @if ($paginator->onFirstPage())
                        <span class="{{ $disabledClasses }} {{ $groupClasses }} rounded-r-none" aria-disabled="true">
                            <x-lucide-arrow-left class="size-5" aria-hidden="true" />
                            <span class="sr-only">{{ __('ui::ui.previous') }}</span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('ui::ui.previous') }}"
                            class="{{ $linkClasses }} {{ $groupClasses }} rounded-r-none"
                            wire:click.prevent="previousPage('{{ $pageName }}')" x-on:click="toTop()">
                            <x-lucide-arrow-left class="size-5" />
                        </a>
                    @endif

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="{{ $disabledClasses }} {{ $groupClasses }} rounded-none cursor-default" aria-disabled="true">{{ $element }}</span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page"
                                        class="btn-base {{ $groupClasses }} relative z-10 rounded-none font-semibold bg-blue-600 border-blue-600 text-white cursor-default hover:shadow-sm"
                                        wire:key="paginator-{{ $pageName }}-page-{{ $page }}">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="{{ $linkClasses }} {{ $groupClasses }} rounded-none"
                                        wire:key="paginator-{{ $pageName }}-page-{{ $page }}"
                                        wire:click.prevent="gotoPage({{ $page }}, '{{ $pageName }}')" x-on:click="toTop()">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('ui::ui.next') }}"
                            class="{{ $linkClasses }} {{ $groupClasses }} rounded-l-none"
                            wire:click.prevent="nextPage('{{ $pageName }}')" x-on:click="toTop()">
                            <x-lucide-arrow-right class="size-5" />
                        </a>
                    @else
                        <span class="{{ $disabledClasses }} {{ $groupClasses }} rounded-l-none" aria-disabled="true">
                            <x-lucide-arrow-right class="size-5" aria-hidden="true" />
                            <span class="sr-only">{{ __('ui::ui.next') }}</span>
                        </span>
                    @endif
                </div>
            </div>
        </nav>
    @endif
</div>
