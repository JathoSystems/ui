@props([
    'handler',
    'as' => 'div',
    'group' => null,
    'groupId' => null,
])

{{--
    Calls handler($item, $position), or handler($item, $position, $groupId) for lists that share a `group`.

    <x-ui::sortable handler="moveItem" class="flex flex-col gap-2">
        @foreach ($items as $item)
            <x-ui::sortable.item :item="$item->id" wire:key="item-{{ $item->id }}">
                <x-ui::sortable.handle /> {{ $item->name }}
            </x-ui::sortable.item>
        @endforeach
    </x-ui::sortable>
--}}

{{-- Livewire ignores a wire:sort that comes after wire:sort:group. --}}
<{{ $as }} wire:sort="{{ $handler }}" @if ($group) wire:sort:group="{{ $group }}" wire:sort:group-id="{{ $groupId }}" @endif {{ $attributes }}>
    @if ($group)
        {{-- Livewire looks for handles once, so an empty list needs one too. --}}
        <template><i wire:sort:handle></i></template>
    @endif
    {{ $slot }}
</{{ $as }}>
