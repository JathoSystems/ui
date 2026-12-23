@props([
    'title' => '',
    'trigger' => null,
    'triggerClass' => '',
    'closable' => true,
    'openEvent' => null,
    'closeEvent' => null,
])

<div x-data="{
    open: false,
    trapped: false,
    init() {
        this.$watch('open', (open) => {
            if (! open) return this.trapped = false;
            const nextFrame = document.visibilityState === 'visible' ? requestAnimationFrame : setTimeout;
            nextFrame(() => nextFrame(() => this.trapped = this.open));
        });
    },
    openModal() {
        this.open = true;
        this.$dispatch('modal:opened');
    },
    closeModal() {
        this.open = false;
    }
}" x-on:close-modal.stop="closeModal()"
    @if ($openEvent) x-on:{{ $openEvent }}.window="openModal()" @endif
    @if ($closeEvent) x-on:{{ $closeEvent }}.window="closeModal()" @endif>

    @if ($trigger)
        <div @click="openModal()" class="cursor-pointer {{ $triggerClass }}">
            {{ $trigger }}
        </div>
    @endif

    <template x-teleport="body" x-on:close-modal.stop="closeModal()">
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-out duration-180 motion-reduce:transition-none"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.stop="closeModal()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none;">

        <div @click="closeModal()" class="absolute inset-0 bg-zinc-950/55 backdrop-blur-sm"></div>

        <div x-show="open"
             x-trap.noscroll="trapped"
             x-effect="trapped && setTimeout(() => {
                 if ($el.querySelector('[autofocus]') || ! matchMedia('(hover: hover) and (pointer: fine)').matches) return;
                 $el.querySelector('[data-ui-modal-body]')?.querySelector(':is(input:not([type=hidden]), select, textarea, button.ui-control):not([disabled])')?.focus();
             }, 50)"
             role="dialog"
             aria-modal="true"
             @if ($title) aria-label="{{ $title }}" @endif
             x-transition:enter="transition ease-spring duration-400 motion-reduce:transition-none"
             x-transition:enter-start="opacity-0 translate-y-2.5 scale-[.94]"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-out duration-180 motion-reduce:transition-none"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-[.97]"
             {{ $attributes->merge(['class' => 'relative w-full max-h-[80vh] overflow-auto max-w-lg bg-white dark:bg-zinc-800 rounded-2xl shadow-[0_18px_40px_-12px_rgb(15_23_42/.28),0_4px_10px_rgb(15_23_42/.08)] dark:shadow-[0_20px_44px_-12px_rgb(0_0_0/.7),0_4px_10px_rgb(0_0_0/.35)] border border-gray-200 dark:border-zinc-700']) }}
             @click.stop>

            @isset($header)
                {{ $header }}
            @elseif ($title || $closable)
                <div class="sticky top-0 z-10 flex items-center justify-between gap-4 rounded-t-2xl px-5 py-4 border-b border-gray-200 dark:border-zinc-700 bg-white dark:bg-zinc-800">
                    @if ($title)
                        <h2 class="min-w-0 text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h2>
                    @endif

                    @if ($closable)
                        <button type="button" @click="closeModal()" aria-label="{{ __('ui::ui.close') }}"
                                class="-mr-1.5 grid size-8 place-items-center rounded-lg text-gray-500 dark:text-zinc-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-zinc-700 active:scale-[.92] transition-[color,background-color,transform] duration-150 motion-reduce:transition-none cursor-pointer outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                            <x-lucide-x class="size-5" aria-hidden="true" />
                        </button>
                    @endif
                </div>
            @endisset

            <div data-ui-modal-body class="p-5">
                {{ $slot }}
            </div>
        </div>
    </div>
    </template>
</div>
