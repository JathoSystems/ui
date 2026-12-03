{{-- The arrow keys move the item one place by calling the handler of the surrounding wire:sort list. --}}
<button type="button" wire:sort:handle aria-label="{{ __('ui::ui.drag_to_reorder') }}" title="{{ __('ui::ui.drag_to_reorder') }}"
    x-data="{
        moving: false,
        move(step) {
            const item = this.$el.closest('[wire\\:sort\\:item]')
            const list = item?.parentElement
            const handler = list?.getAttribute('wire:sort')
            if (this.moving || ! handler || ! /^\w+$/.test(handler)) return

            const key = item.getAttribute('wire:sort:item')
            const items = Array.from(list.children).filter((child) => child.hasAttribute('wire:sort:item'))
            const position = items.indexOf(item) + step
            if (position < 0 || position >= items.length) return

            const params = [key, position]
            if (list.hasAttribute('wire:sort:group-id')) params.push(list.getAttribute('wire:sort:group-id'))

            this.moving = true
            this.$wire.call(handler, ...params).catch(() => {}).finally(() => this.$nextTick(() => {
                this.moving = false
                if (! [this.$el, document.body].includes(document.activeElement)) return

                Array.from(list.children)
                    .find((child) => child.getAttribute('wire:sort:item') === key)
                    ?.querySelector('[wire\\:sort\\:handle]')
                    ?.focus()
            }))
        },
    }"
    x-on:keydown.arrow-up.prevent="move(-1)"
    x-on:keydown.arrow-left.prevent="move(-1)"
    x-on:keydown.arrow-down.prevent="move(1)"
    x-on:keydown.arrow-right.prevent="move(1)"
    {{ $attributes->class('flex items-center justify-center size-6 shrink-0 rounded cursor-grab active:cursor-grabbing opacity-60 hover:opacity-100 focus-visible:opacity-100 hover:bg-gray-200 dark:hover:bg-zinc-700') }}>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @else
        <x-lucide-grip-vertical class="size-4" />
    @endif
</button>
