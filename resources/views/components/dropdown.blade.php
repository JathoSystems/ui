@props(['trigger', 'triggerClass' => '', 'align' => null])

{{--
    align: start | end   shrinks the trigger to its content and lines the panel up with that side.
    Left out, the trigger fills its container.
--}}

@php
    $alignClasses = match ($align) {
        'start' => 'w-fit max-w-full',
        'end' => 'w-fit max-w-full ml-auto',
        default => '',
    };
@endphp

<div>
    <div
        x-data="{
            open: false,
            dropdownTop: '0px',
            dropdownLeft: 'auto',
            dropdownRight: 'auto',
            _onScrollOrResize: null,
            init() {
                this.$watch('open', () => this.syncTriggerState());
                this.$nextTick(() => {
                    this.syncTriggerState();
                    new MutationObserver(() => this.syncTriggerState())
                        .observe(this.$refs.trigger, { subtree: true, childList: true, attributes: true, attributeFilter: ['aria-expanded'] });
                });
                this._onScrollOrResize = () => { if (this.open) this.updatePosition(); };
                window.addEventListener('scroll', this._onScrollOrResize, true);
                window.addEventListener('resize', this._onScrollOrResize);
            },
            destroy() {
                window.removeEventListener('scroll', this._onScrollOrResize, true);
                window.removeEventListener('resize', this._onScrollOrResize);
            },
            updatePosition() {
                const rect = this.$refs.trigger.getBoundingClientRect();
                const { offsetHeight: dropdownHeight, offsetWidth: dropdownWidth } = this.$refs.dropdown;
                const spaceBelow = window.innerHeight - rect.bottom;
                const spaceAbove = rect.top;

                if (spaceBelow < dropdownHeight && spaceAbove > spaceBelow) {
                    this.dropdownTop = (rect.top - dropdownHeight) + 'px';
                } else {
                    this.dropdownTop = rect.bottom + 'px';
                }

                if (@js($align === 'end') ? rect.right - dropdownWidth >= 0 : rect.left + dropdownWidth > window.innerWidth) {
                    this.dropdownLeft = 'auto';
                    this.dropdownRight = (window.innerWidth - rect.right) + 'px';
                } else {
                    this.dropdownLeft = rect.left + 'px';
                    this.dropdownRight = 'auto';
                }
            },
            triggerControl() {
                return this.$refs.trigger.querySelector('button, a[href], [tabindex]');
            },
            syncTriggerState() {
                const control = this.triggerControl();
                if (! control) return;
                const expanded = this.open ? 'true' : 'false';
                if (control.getAttribute('aria-expanded') !== expanded) control.setAttribute('aria-expanded', expanded);
                if (! control.hasAttribute('aria-haspopup')) control.setAttribute('aria-haspopup', 'true');
            },
            items() {
                return [...this.$refs.dropdown.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex=\'-1\'])')].filter(el => el.offsetParent);
            },
            move(event, step) {
                if (event.target.closest('input, textarea, select, [role=combobox], [role=listbox]')) return;
                event.preventDefault();
                if (! this.open) return this.openDropdown(step < 0 ? -1 : 0);
                const items = this.items();
                if (! items.length) return;
                const current = items.indexOf(document.activeElement);
                const next = step === 'first' ? 0 : step === 'last' ? items.length - 1
                    : current === -1 ? (step > 0 ? 0 : items.length - 1) : (current + step + items.length) % items.length;
                items[next].focus();
            },
            openDropdown(focusItem = null) {
                this.open = true;
                this.$nextTick(() => {
                    this.updatePosition();
                    if (focusItem !== null) this.items().at(focusItem)?.focus({ preventScroll: true });
                });
            },
            closeDropdown(returnFocus = false) {
                this.open = false;
                if (returnFocus) this.triggerControl()?.focus();
            }
        }"
        @click.outside="closeDropdown()"
        @keydown.escape="if (open) { $event.stopPropagation(); closeDropdown(true); }"
        @keydown.arrow-down="move($event, 1)"
        @keydown.arrow-up="move($event, -1)"
        @keydown.home="open && move($event, 'first')"
        @keydown.end="open && move($event, 'last')"
        @focusout="if (open && $event.relatedTarget && ! $el.contains($event.relatedTarget)) closeDropdown()"
        @modal:opened.window="closeDropdown()"
    >
        <div x-ref="trigger" @click="open ? closeDropdown() : openDropdown($event.detail === 0 ? 0 : null)" class="cursor-pointer {{ $alignClasses }} {{ $triggerClass }}">
            {{ $trigger }}
        </div>

        <div
            x-show="open"
            x-ref="dropdown"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            :style="{ position: 'fixed', top: dropdownTop, left: dropdownLeft, right: dropdownRight, zIndex: 200 }"
            {{ $attributes->merge(['class' => 'p-2 bg-white dark:bg-zinc-800 rounded-lg shadow-xl border border-gray-200 dark:border-zinc-700']) }}
            style="display: none;"
            @click.stop
        >
            {{ $slot }}
        </div>
    </div>
</div>
