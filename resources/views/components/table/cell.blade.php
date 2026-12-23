{{-- On phones the table scrolls sideways; give a long-text cell `max-md:whitespace-normal` to let it wrap. --}}
<td {{ $attributes->merge(['class' => 'px-4 py-3.5 text-sm max-md:whitespace-nowrap']) }}>
    {{ $slot }}
</td>
