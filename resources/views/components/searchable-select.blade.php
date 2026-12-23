@props([
    'name' => null,
    'label' => null,
    'options' => [],
    'placeholder' => null,
    'value' => null,
    'help' => null,
    'containerClass' => '',
])

@php
    $state = new \JathoSystems\Ui\View\FieldState($attributes, $errors, $name, $label, $help, $__livewire ?? null);
    $placeholder ??= __('ui::ui.choose');
    $searchLabel = __('ui::ui.search');
    $accessibleLabel = $label ?? $attributes->get('aria-label');
    $invalidDescribedBy = trim("{$state->helpId} {$state->errorId}") ?: null;

    $formattedOptions = collect($options)
        ->map(fn ($optionLabel, $optionValue) => ['value' => (string) $optionValue, 'label' => (string) $optionLabel])
        ->values()
        ->all();
@endphp

<x-ui::field :name="$state->name" :label="$label" :help="$help" :required="$attributes->has('required')" :class="$containerClass" :wraps-control="false" :described-id="$state->id"
    wire:key="searchable-select-{{ $state->name }}-{{ md5(json_encode($formattedOptions)) }}">
    <div
        wire:ignore
        class="relative mt-1"
        x-data="{
            open: false,
            search: '',
            activeValue: null,
            panelWidth: 0,
            invalid: @js($state->hasError),
            selectedValue: @js($value !== null ? (string) $value : ''),
            options: @js($formattedOptions),
            placeholder: @js($placeholder),
            init() {
                const field = this.$root.closest('[data-ui-field]');
                new MutationObserver(() => this.invalid = field.querySelector(':scope > [data-ui-error]') !== null).observe(field, { childList: true });
            },
            get selected() {
                return this.options.find(o => o.value === this.normalize(this.selectedValue)) ?? null;
            },
            get selectedLabel() {
                return this.selected?.label ?? this.placeholder;
            },
            get hasMatches() {
                return this.options.some(o => this.matches(o.label));
            },
            normalize(value) {
                return value === null || value === undefined ? '' : String(value);
            },
            matches(optionLabel) {
                return this.search === '' || optionLabel.toLowerCase().includes(this.search.toLowerCase());
            },
            visibleOptions() {
                return this.options.filter(o => this.matches(o.label));
            },
            openDropdown() {
                this.panelWidth = this.$refs.trigger.offsetWidth;
                this.open = true;
                this.activeValue = this.normalize(this.selectedValue);
                this.$nextTick(() => {
                    this.$refs.searchInput.focus();
                    this.scrollToActive();
                });
            },
            close() {
                this.open = false;
                this.search = '';
            },
            move(step) {
                const visible = this.visibleOptions();
                if (visible.length === 0) return;
                const current = visible.findIndex(o => o.value === this.activeValue);
                const next = current === -1 ? 0 : (current + step + visible.length) % visible.length;
                this.activeValue = visible[next].value;
                this.$nextTick(() => this.scrollToActive());
            },
            scrollToActive() {
                this.$refs.list.querySelector('[data-active]')?.scrollIntoView({ block: 'nearest' });
            },
            selectActive() {
                const visible = this.visibleOptions();
                const active = visible.find(o => o.value === this.activeValue) ?? visible[0];
                if (active) this.select(active.value);
            },
            select(value) {
                this.selectedValue = value === '' ? null : value;
                this.close();
                this.$refs.trigger.focus();
            },
            activeOptionId() {
                const index = this.options.findIndex(o => o.value === this.activeValue);
                return this.open && index !== -1 && this.matches(this.options[index].label) ? this.$id('ui-option', index) : null;
            },
        }"
        x-id="['ui-listbox', 'ui-option']"
        x-modelable="selectedValue"
        {{ $attributes->whereStartsWith('wire:model') }}
        @click.outside="close()"
        @keydown.escape="if (open) { $event.stopPropagation(); close(); $refs.trigger.focus(); }"
    >
        @if ($state->name)
            <input type="hidden" name="{{ $state->name }}" :value="selectedValue ?? ''">
        @endif

        <button
            type="button"
            x-ref="trigger"
            @click="open ? close() : openDropdown()"
            @keydown.arrow-down.prevent="openDropdown()"
            :aria-expanded="open"
            aria-haspopup="listbox"
            :aria-controls="$id('ui-listbox')"
            :aria-invalid="invalid"
            :aria-describedby="invalid ? @js($invalidDescribedBy) : @js($state->helpId)"
            @if ($accessibleLabel) :aria-label="@js($accessibleLabel.': ') + selectedLabel" @endif
            class="ui-control h-[42px] text-left flex items-center justify-between cursor-pointer"
        >
            <span x-text="selectedLabel" :class="selected ? '' : 'text-gray-500 dark:text-zinc-400'" class="truncate"></span>
            <x-lucide-chevrons-up-down class="size-4 shrink-0 ml-2 text-gray-500 dark:text-zinc-400" aria-hidden="true" />
        </button>

        <div
            x-show="open"
            x-anchor.bottom-start.fixed="$refs.trigger"
            x-transition:enter="transition ease-out duration-150 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0 -translate-y-1 scale-[.98]"
            x-transition:enter-end="opacity-100 scale-100"
            :style="{ width: panelWidth + 'px' }"
            @resize.window="if (open) panelWidth = $refs.trigger.offsetWidth"
            :inert="! open"
            class="z-200 overflow-hidden bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg shadow-xl"
            style="display: none;"
        >
            <div class="p-2 border-b border-gray-200 dark:border-zinc-700">
                <input
                    x-model="search"
                    x-ref="searchInput"
                    @input="activeValue = visibleOptions()[0]?.value ?? null"
                    @keydown.arrow-down.prevent="move(1)"
                    @keydown.arrow-up.prevent="move(-1)"
                    @keydown.enter.prevent="selectActive()"
                    @keydown.tab="close(); $refs.trigger.focus()"
                    type="text"
                    role="combobox"
                    aria-autocomplete="list"
                    aria-expanded="true"
                    :aria-controls="$id('ui-listbox')"
                    :aria-activedescendant="activeOptionId()"
                    aria-label="{{ $accessibleLabel ? $accessibleLabel.': '.$searchLabel : $searchLabel }}"
                    autocomplete="off"
                    placeholder="{{ $searchLabel }}"
                    class="ui-control ui-control-inner h-9"
                >
            </div>
            <div x-ref="list" role="listbox" :id="$id('ui-listbox')" aria-label="{{ $accessibleLabel ?? $searchLabel }}" class="max-h-48 overflow-y-auto">
                @foreach ($formattedOptions as $option)
                    <div
                        role="option"
                        :id="$id('ui-option', {{ $loop->index }})"
                        x-show="matches(@js($option['label']))"
                        :data-active="activeValue === @js($option['value']) ? '' : null"
                        :aria-selected="normalize(selectedValue) === @js($option['value'])"
                        @click="select(@js($option['value']))"
                        @mouseenter="activeValue = @js($option['value'])"
                        :class="{ 'bg-gray-100 dark:bg-zinc-700': activeValue === @js($option['value']) }"
                        class="px-3 py-2 cursor-pointer text-sm text-black dark:text-white transition-colors duration-100 aria-selected:font-medium"
                    >{{ $option['label'] }}</div>
                @endforeach
            </div>
            <div role="status">
                <div x-show="! hasMatches" class="px-3 py-2 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('ui::ui.no_results') }}
                </div>
            </div>
        </div>
    </div>
</x-ui::field>
