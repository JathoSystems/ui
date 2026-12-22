@props([
    'heading' => null,
    'icon' => 'file-text',
    'handler' => null,
    'group' => null,
    'groupId' => null,
])

{{--
    List below a nav item. With a `handler` (a Livewire method) the items can be reordered, see <x-ui::sortable>.
    Lists that share a `group` also take each other's items; the handler then gets the target's `group-id` as well.

    @foreach ($pages as $page)
        <x-ui::nav-tree :heading="$page->title" handler="move" group="projects" :group-id="$page->id" wire:key="page-{{ $page->id }}">
            @foreach ($page->projects as $project)
                <x-ui::nav-tree.item :item="$project->id" :href="..." :meta="$project->media_count" sortable wire:key="project-{{ $project->id }}">
                    {{ $project->name }}
                </x-ui::nav-tree.item>
            @endforeach
        </x-ui::nav-tree>
    @endforeach
--}}

<div data-ui-nav-tree {{ $attributes }}>
    @if ($heading)
        <p class="ui-nav-tree-heading">
            <x-dynamic-component :component="'lucide-'.$icon" class="size-3.5 shrink-0" aria-hidden="true" />
            <span class="truncate">{{ $heading }}</span>
        </p>
    @endif

    @if ($handler)
        <x-ui::sortable as="ul" :handler="$handler" :group="$group" :group-id="$groupId" :aria-label="$heading" class="ui-nav-tree-list">{{ $slot }}</x-ui::sortable>
    @else
        <ul @if ($heading) aria-label="{{ $heading }}" @endif class="ui-nav-tree-list">{{ $slot }}</ul>
    @endif
</div>
