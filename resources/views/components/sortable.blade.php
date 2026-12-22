@props([
    'handler',
    'as' => 'div',
    'group' => null,
    'groupId' => null,
])

{{--
    Calls handler($item, $position) with a zero-based position. With handles, only a handle starts a drag.
    Lists with the same `group` take each other's items and call handler($item, $position, $groupId) on the list dropped in.

    <x-ui::sortable handler="moveItem" class="flex flex-col gap-2">
        @foreach ($items as $item)
            <x-ui::sortable.item :item="$item->id" wire:key="item-{{ $item->id }}">
                <x-ui::sortable.handle /> {{ $item->name }}
            </x-ui::sortable.item>
        @endforeach
    </x-ui::sortable>
--}}

{{-- wire:sort has to come before wire:sort:group: Livewire stops reading attributes at the group. --}}
<{{ $as }} wire:sort="{{ $handler }}" @if ($group) wire:sort:group="{{ $group }}" wire:sort:group-id="{{ $groupId }}" @endif {{ $attributes }}>
    @if ($group)
        {{-- Livewire looks for handles once, so an empty list has to show it uses them. --}}
        <template><i wire:sort:handle></i></template>
    @endif
    {{ $slot }}
</{{ $as }}>
