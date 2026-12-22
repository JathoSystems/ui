<button type="button" wire:sort:handle aria-label="{{ __('ui::ui.drag_to_reorder') }}" title="{{ __('ui::ui.drag_to_reorder') }}"
    x-data="{
        move(step) {
            const item = $el.closest('[wire\\:sort\\:item]'), list = item.parentElement, key = item.getAttribute('wire:sort:item');
            const itemsIn = (target) => [...target.querySelectorAll(':scope > [wire\\:sort\\:item]')];
            const group = list.getAttribute('wire:sort:group');
            const lists = group ? [...$root.closest('[wire\\:id]').querySelectorAll(`[wire\\:sort\\:group='${group}']`)] : [list];
            let target = list, position = itemsIn(list).indexOf(item) + step;
            if (! itemsIn(list)[position]) {
                target = lists[lists.indexOf(list) + step];
                if (! target) return;
                position = step > 0 ? 0 : itemsIn(target).length;
            }

            $wire.call(target.getAttribute('wire:sort'), key, position, ...(group ? [target.getAttribute('wire:sort:group-id')] : [])).then(() => $nextTick(() => {
                if ([$el, document.body].includes(document.activeElement)) document.querySelector(`[wire\\:sort='${target.getAttribute('wire:sort')}'] > [wire\\:sort\\:item='${key}'] [wire\\:sort\\:handle]`)?.focus();
            }));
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
