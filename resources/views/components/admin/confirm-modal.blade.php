@props([
    'open' => false,
    'title' => 'Confirmation',
    'message' => 'Êtes-vous sûr de vouloir effectuer cette action ?',
    'confirmText' => 'Confirmer',
    'cancelText' => 'Annuler',
    'confirmAction' => null,
])

<div x-data="{ open: @entangle($attributes->wire('model')).defer ?? @json($open) }" x-show="open" x-transition.opacity
    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 px-4" style="display: none;" role="dialog"
    aria-modal="true">
    <div @click.away="open = false"
        class="w-full max-w-md space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-xl transition dark:border-slate-800 dark:bg-slate-900">
        <div class="space-y-2 text-center">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $title }}</h2>
            <p class="text-sm text-slate-600 dark:text-slate-300">{{ $message }}</p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:justify-center">
            <button type="button" @click="open = false"
                class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                {{ $cancelText }}
            </button>

            <button type="button"
                @click.prevent="
                    {{ $confirmAction ?? '' }};
                    open = false;
                "
                class="inline-flex items-center justify-center gap-2 rounded-full bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-red-700">
                {{ $confirmText }}
            </button>
        </div>
    </div>
</div>
