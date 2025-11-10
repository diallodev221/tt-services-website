@props(['type' => 'success', 'message' => 'Opération réussie'])

@php
    $styles = [
        'success' => 'bg-emerald-500 text-white',
        'error' => 'bg-red-500 text-white',
        'warning' => 'bg-amber-500 text-white',
        'info' => 'bg-blue-600 text-white',
    ];
@endphp

<div x-data="{ show: true }" x-show="show" x-transition.opacity
    class="pointer-events-auto rounded-2xl px-4 py-3 text-sm font-semibold shadow-lg {{ $styles[$type] ?? $styles['info'] }}">
    <div class="flex items-center gap-3">
        <span>
            @switch($type)
                @case('success')
                    ✅
                @break

                @case('error')
                    ⚠️
                @break

                @case('warning')
                    🟡
                @break

                @default
                    ℹ️
            @endswitch
        </span>
        <span>{{ $message }}</span>
        <button @click="show = false" class="text-white/70 hover:text-white">✕</button>
    </div>
</div>
