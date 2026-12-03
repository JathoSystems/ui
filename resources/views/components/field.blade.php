@props([
    'name' => null,
    'label' => null,
    'help' => null,
    'required' => false,
    'inline' => false,
    'wrapsControl' => true,
    'describedId' => null,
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
        <p @if ($describedId) id="{{ $describedId }}-help" @endif class="text-[13px] leading-[18px] mt-1 flex flex-row gap-1.5 items-center text-gray-600 dark:text-gray-400">
            <x-lucide-info class="size-4 shrink-0" />
            {{ $help }}
        </p>
    @endif

    @if ($name)
        @error($name)
            <p role="alert" data-ui-error @if ($describedId) id="{{ $describedId }}-error" @endif
                x-data="{
                    submitted: false,
                    _form: null,
                    _onSubmit: null,
                    _stopListening: null,
                    init() {
                        const c = this.control();
                        if (c && ! matchMedia('(prefers-reduced-motion: reduce)').matches) { c.classList.remove('animate-ui-shake'); void c.offsetWidth; c.classList.add('animate-ui-shake'); c.addEventListener('animationend', () => c.classList.remove('animate-ui-shake'), { once: true }); }
                        this._form = this.$el.closest('form');
                        this._onSubmit = () => this.submitted = true;
                        this._form?.addEventListener('submit', this._onSubmit);
                        this._stopListening = window.Livewire?.hook('morphed', ({ el }) => {
                            if (! this.submitted || ! el.contains(this.$el)) return;
                            this.submitted = false;
                            this.focusControlIfFocusWasLost();
                        });
                        this.$nextTick(() => this.focusControlIfFocusWasLost());
                    },
                    destroy() {
                        this._form?.removeEventListener('submit', this._onSubmit);
                        this._stopListening?.();
                    },
                    control() {
                        const field = this.$el.closest('[data-ui-field]');
                        return field?.querySelector('.ui-control') ?? field?.querySelector('input:not([type=hidden]), select, textarea, button');
                    },
                    focusControlIfFocusWasLost() {
                        const active = document.activeElement;
                        if (active && active !== document.body && ! active.disabled) return;
                        const scope = this._form ?? this.$el.closest('[role=dialog], [wire\\:id]') ?? document.body;
                        if (scope.querySelector('[data-ui-error]') === this.$el) this.control()?.focus();
                    },
                }"
                class="text-red-600 dark:text-red-400 text-[13px] leading-[18px] mt-1 motion-safe:animate-ui-error-in">{{ $message }}</p>
        @enderror
    @endif
</div>
