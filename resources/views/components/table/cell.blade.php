@props(['wrap' => false])

{{-- On phones the table scrolls sideways and cells stay on one line; `wrap` lets a long-text cell wrap. --}}
<td {{ $attributes->class(['px-4 py-3.5 text-sm', 'max-md:whitespace-nowrap' => ! $wrap]) }}>
    {{ $slot }}
</td>
