@extends('layouts.admin')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Catégories</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Organisez vos familles de produits et sous-catégories.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="button"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-blue-700"
                    x-data @click="$dispatch('open-category-modal', { mode: 'create' })">
                    + Nouvelle catégorie
                </button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.2fr,0.8fr]">
            <section
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <header class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Arborescence</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Vue hiérarchique des catégories &
                            sous-catégories.</p>
                    </div>
                    <button type="button"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                        Exporter
                    </button>
                </header>

                <div class="space-y-3">
                    @foreach ($categories->whereNull('parent_id') as $category)
                        <article class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $category->name }}
                                    </h3>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $category->description }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700"
                                        @click="$dispatch('open-category-modal', { mode: 'edit', categoryId: {{ $category->id }} })">
                                        ✏️
                                    </button>
                                    <button type="button"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-red-200 hover:text-red-600 dark:border-slate-700">
                                        🗑️
                                    </button>
                                </div>
                            </div>
                            @if ($category->children->isNotEmpty())
                                <div class="mt-3 space-y-2 rounded-2xl bg-slate-50 p-4 dark:bg-slate-900/60">
                                    @foreach ($category->children as $child)
                                        <div
                                            class="flex items-center justify-between rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-600 dark:border-slate-700 dark:text-slate-300">
                                            <span>{{ $child->name }}</span>
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs text-slate-400">{{ $child->products_count }}
                                                    produits</span>
                                                <button type="button"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700">
                                                    ✏️
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <button type="button"
                                class="mt-3 inline-flex items-center gap-2 rounded-full border border-dashed border-slate-300 px-4 py-2 text-xs font-semibold text-slate-500 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700"
                                @click="$dispatch('open-category-modal', { mode: 'create', parentId: {{ $category->id }} })">
                                + Ajouter une sous-catégorie
                            </button>
                        </article>
                    @endforeach
                </div>
            </section>

            <section
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Statistiques</h2>
                <div class="grid gap-4 text-sm text-slate-600 dark:text-slate-300">
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Catégories actives</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-white">{{ $categories->count() }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Sous-catégories</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-white">
                            {{ $categories->whereNotNull('parent_id')->count() }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Produits associés</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-white">{{ $productCount ?? 0 }}</p>
                    </div>
                </div>

                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Tags & segments</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach (['Gaming', 'Professionnel', 'Accessoires', 'Reconditionné'] as $tag)
                        <span class="product-tag">{{ $tag }}</span>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
