@extends('layouts.admin')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Promotions</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Planifiez des campagnes, codes promo et offres ciblées.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.promotions.create') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-blue-700">
                    + Nouvelle promotion
                </a>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            @forelse ($promotions as $promotion)
                <article
                    class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <span
                            class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ strtoupper($promotion->type) }}</span>
                        <span
                            class="inline-flex items-center rounded-full bg-blue-600/10 px-3 py-1 text-xs font-semibold text-blue-600 dark:bg-blue-500/10 dark:text-blue-300">
                            {{ $promotion->code ?? 'AUTO' }}
                        </span>
                    </div>
                    <h2 class="mt-4 text-xl font-semibold text-slate-900 dark:text-white">{{ $promotion->name }}</h2>
                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">{{ $promotion->description }}</p>
                    <div class="mt-4 flex flex-wrap items-center gap-3 text-xs text-slate-400">
                        <span>Début : {{ $promotion->starts_at?->format('d M Y') ?? '—' }}</span>
                        <span>Fin : {{ $promotion->ends_at?->format('d M Y') ?? '—' }}</span>
                    </div>
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                        <div class="text-sm font-semibold text-blue-600 dark:text-blue-300">
                            @if ($promotion->value_type === 'percent')
                                -{{ $promotion->value }} %
                            @else
                                -{{ number_format($promotion->value, 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.promotions.edit', ['promotion' => $promotion->id ?? $loop->iteration]) }}"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700">
                                ✏️
                            </a>
                            <button type="button"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-red-200 hover:text-red-600 dark:border-slate-700">
                                🗑️
                            </button>
                        </div>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach ($promotion->categories ?? [] as $category)
                            <span class="product-tag">{{ $category->name }}</span>
                        @endforeach
                    </div>
                </article>
            @empty
                <div
                    class="col-span-full rounded-3xl border border-dashed border-slate-300 p-12 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                    Aucune promotion active pour le moment.
                </div>
            @endforelse
        </div>
    </div>
@endsection
