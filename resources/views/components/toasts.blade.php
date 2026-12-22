@props([
    'position' => 'bottom-right',
    'duration' => 4000,
])

@php
    $positionClasses = match ($position) {
        'top-right' => 'top-4 right-4',
        'top-left' => 'top-4 left-4',
        'bottom-left' => 'bottom-4 left-4',
        default => 'bottom-4 right-4',
    };

    $sessionToast = session('toast');
@endphp

<div
    x-data="{
        toasts: [],
        nextId: 0,
        add({ message, variant = 'success', duration = @js($duration), action = null }) {
            const id = this.nextId++;
            this.toasts.push({ id, message, variant, duration, action, leaving: false, paused: false, timer: null });
            this.hold(this.toasts.at(-1), false);
        },
        hold(toast, paused) {
            clearTimeout(toast.timer);
            toast.paused = paused;
            if (! paused && toast.duration > 0) toast.timer = setTimeout(() => this.remove(toast.id), toast.duration);
        },
        remove(id) {
            const toast = this.toasts.find(t => t.id === id);
            if (! toast || toast.leaving) return;
            toast.leaving = true;
            const delay = matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 200;
            setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), delay);
        },
        barClassFor(variant) {
            return {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-yellow-500',
                info: 'bg-blue-500',
            }[variant] ?? 'bg-gray-400';
        },
    }"
    x-init="@if ($sessionToast) add(@js(is_array($sessionToast) ? $sessionToast : ['message' => $sessionToast])) @endif"
    x-on:toast.window="add(Array.isArray($event.detail) ? $event.detail[0] : $event.detail)"
    {{ $attributes->class(['fixed z-300 flex flex-col gap-2.5 w-[340px] max-w-[calc(100vw-2rem)] pointer-events-none', $positionClasses]) }}
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            role="status"
            @mouseenter="hold(toast, true)"
            @mouseleave="$el.contains(document.activeElement) || hold(toast, false)"
            @focusin="hold(toast, true)"
            @focusout="$el.matches(':hover') || hold(toast, false)"
            :class="toast.leaving && 'opacity-0 translate-x-6'"
            class="pointer-events-auto relative flex items-start gap-2.5 overflow-hidden rounded-xl border border-gray-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 pt-3 pr-3 pb-3.5 pl-3.5 text-sm text-gray-900 dark:text-white shadow-xl
                motion-safe:animate-ui-toast-in transition-[opacity,translate] duration-200 ease-out motion-reduce:transition-none"
        >
            <span class="mt-px shrink-0">
                <x-lucide-circle-check x-show="toast.variant === 'success'" class="size-[18px] text-green-600 dark:text-green-400" aria-hidden="true" />
                <x-lucide-circle-x x-show="toast.variant === 'error'" class="size-[18px] text-red-600 dark:text-red-400" aria-hidden="true" />
                <x-lucide-triangle-alert x-show="toast.variant === 'warning'" class="size-[18px] text-yellow-600 dark:text-yellow-400" aria-hidden="true" />
                <x-lucide-info x-show="! ['success', 'error', 'warning'].includes(toast.variant)" class="size-[18px] text-blue-600 dark:text-blue-400" aria-hidden="true" />
            </span>
            <span class="flex-1" x-text="toast.message"></span>
            <template x-if="toast.action">
                <button type="button" x-text="toast.action.label" @click="$dispatch(toast.action.event, toast.action.params ?? {}); remove(toast.id)"
                    class="-my-0.5 min-h-[26px] shrink-0 rounded-[7px] px-1.5 font-semibold text-blue-700 dark:text-blue-400 hover:bg-gray-100 dark:hover:bg-zinc-700 transition-colors cursor-pointer outline-none focus-visible:ring-2 focus-visible:ring-blue-500"></button>
            </template>
            <button type="button" @click="remove(toast.id)" aria-label="{{ __('ui::ui.close') }}"
                class="-my-0.5 grid size-[26px] shrink-0 place-items-center rounded-[7px] text-gray-500 dark:text-zinc-400 hover:bg-gray-100 dark:hover:bg-zinc-700 hover:text-gray-900 dark:hover:text-white transition-colors cursor-pointer outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                <x-lucide-x class="size-4" />
            </button>
            {{-- Countdown until the toast closes itself --}}
            <span x-show="toast.duration > 0 && ! toast.paused" aria-hidden="true"
                :class="barClassFor(toast.variant)"
                :style="`animation: ui-toast-bar ${toast.duration}ms linear forwards`"
                class="absolute inset-x-0 bottom-0 h-[3px] origin-left motion-reduce:hidden"></span>
        </div>
    </template>
</div>
