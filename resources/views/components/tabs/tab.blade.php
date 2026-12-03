@props(['name'])

<button
    type="button"
    role="tab"
    data-tab="{{ $name }}"
    :id="$id('ui-tabs', @js('tab-'.Str::slug($name)))"
    :aria-controls="$id('ui-tabs', @js('panel-'.Str::slug($name)))"
    @click="active = @js($name)"
    :aria-selected="active === @js($name) ? 'true' : 'false'"
    :tabindex="active === @js($name) ? 0 : -1"
    :class="active === @js($name)
        ? 'text-blue-600 dark:text-blue-400'
        : 'text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white hover:bg-gray-50 dark:hover:bg-zinc-900'"
    {{ $attributes->class('flex items-center gap-2 rounded-t-lg px-3 py-2 text-sm font-medium cursor-pointer transition-colors duration-200 outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-blue-500/60') }}
>
    {{ $slot }}
</button>
