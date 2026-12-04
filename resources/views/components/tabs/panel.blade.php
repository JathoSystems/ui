@aware(['default' => null])

@props(['name'])

<div
    role="tabpanel"
    :id="$id('ui-tabs', @js('panel-'.Str::slug($name)))"
    :aria-labelledby="$id('ui-tabs', @js('tab-'.Str::slug($name)))"
    x-show="active === @js($name)"
    x-transition:enter="transition duration-[350ms] ease-out motion-reduce:transition-none"
    x-transition:enter-start="opacity-0 translate-y-1.5"
    x-transition:enter-end="opacity-100 translate-y-0"
    @if ($default !== null && $default !== $name) style="display: none;" @endif
    {{ $attributes }}
>
    {{ $slot }}
</div>
