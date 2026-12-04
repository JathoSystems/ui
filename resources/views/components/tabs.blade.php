@props([
    'default' => null,
])

{{--
    Usage example:
    <x-ui::tabs default="editions">
        <x-slot:list>
            <x-ui::tabs.tab name="editions">Edities</x-ui::tabs.tab>
            <x-ui::tabs.tab name="stages">Etappes</x-ui::tabs.tab>
        </x-slot:list>

        <x-ui::tabs.panel name="editions">...</x-ui::tabs.panel>
        <x-ui::tabs.panel name="stages">...</x-ui::tabs.panel>
    </x-ui::tabs>
--}}
<div
    x-data="{
        active: @js($default),
        ink: null,
        animateInk: false,
        init() {
            this.active ??= this.$root.querySelector('[role=tab]')?.dataset.tab ?? null;
            this.$watch('active', () => this.$nextTick(() => this.syncInk()));
            new ResizeObserver(() => this.syncInk()).observe(this.$refs.tablist);
            this.$nextTick(() => this.syncInk());
            setTimeout(() => this.animateInk = true, 50);
        },
        syncInk() {
            const tab = Array.from(this.$refs.tablist.querySelectorAll('[role=tab]')).find(t => t.dataset.tab === this.active);
            this.ink = tab ? { x: tab.offsetLeft, y: tab.offsetTop + tab.offsetHeight - 1, w: tab.offsetWidth } : null;
        },
        tabs() {
            return Array.from(this.$refs.tablist.querySelectorAll('[role=tab]'));
        },
        select(tab) {
            if (! tab) return;
            this.active = tab.dataset.tab;
            tab.focus();
        },
        move(step) {
            const tabs = this.tabs();
            this.select(tabs[(tabs.findIndex(t => t.dataset.tab === this.active) + step + tabs.length) % tabs.length]);
        },
    }"
    x-id="['ui-tabs']"
    x-modelable="active"
    {{ $attributes }}
>
    <div role="tablist" x-ref="tablist" class="relative flex flex-row flex-wrap gap-1 border-b border-gray-200 dark:border-zinc-700 mb-4"
        @keydown.arrow-right.prevent="move(1)"
        @keydown.arrow-left.prevent="move(-1)"
        @keydown.home.prevent="select(tabs().at(0))"
        @keydown.end.prevent="select(tabs().at(-1))">
        {{ $list ?? '' }}
        <span aria-hidden="true" x-show="ink"
            :style="ink && `transform: translateX(${ink.x}px); top: ${ink.y}px; width: ${ink.w}px`"
            :class="animateInk && 'transition-[transform,width,top] duration-[450ms] ease-spring motion-reduce:transition-none'"
            class="pointer-events-none absolute left-0 h-0.5 rounded-full bg-blue-500"
            style="display: none;"></span>
    </div>

    {{ $slot }}
</div>
