@extends('layouts.admin')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Produits</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Gérez votre catalogue : ajout, modification, stocks et
                    promotions.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.products.create') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-blue-700">
                    + Ajouter un produit
                </a>
                <button type="button"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Exporter CSV
                </button>
            </div>
        </div>

        <form
            class="grid gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow dark:border-slate-800 dark:bg-slate-900">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div>
                    <label for="search"
                        class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Recherche</label>
                    <input id="search" name="search" type="text" value="{{ request('search') }}"
                        placeholder="Nom, SKU, référence…"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Catégorie</label>
                    <select name="category"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <option value="">Toutes</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">État</label>
                    <select name="status"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <option value="">Tous</option>
                        <option value="draft" @selected(request('status') === 'draft')>Brouillon</option>
                        <option value="published" @selected(request('status') === 'published')>Publié</option>
                        <option value="archived" @selected(request('status') === 'archived')>Archivé</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Stock</label>
                    <select name="stock"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <option value="">Tous</option>
                        <option value="low" @selected(request('stock') === 'low')>Faible</option>
                        <option value="out" @selected(request('stock') === 'out')>Rupture</option>
                        <option value="high" @selected(request('stock') === 'high')>Disponible</option>
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="flex flex-wrap gap-2">
                    @foreach (['Nouveautés', 'Promo', 'Populaire'] as $tag)
                        <button type="button" class="product-tag">
                            {{ $tag }}
                        </button>
                    @endforeach
                </div>
                <div class="flex flex-wrap gap-3 text-xs">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                        Appliquer
                    </button>
                    <a href="{{ route('admin.products.index') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-red-200 hover:text-red-600 dark:border-slate-700 dark:text-slate-300">
                        Réinitialiser
                    </a>
                </div>
            </div>
        </form>

        <div
            class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div
                class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                <div>{{ $products->total() }} produits</div>
                <div class="flex flex-wrap gap-2">
                    <button class="product-tag hover:border-blue-200 hover:text-blue-600">Publier</button>
                    <button class="product-tag hover:border-blue-200 hover:text-blue-600">Archiver</button>
                    <button class="product-tag hover:border-red-200 hover:text-red-600">Supprimer</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead
                        class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.3em] text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-4">
                                <input type="checkbox" class="rounded border-slate-300">
                            </th>
                            <th class="px-6 py-4">Produit</th>
                            <th class="px-6 py-4">Prix</th>
                            <th class="px-6 py-4">Stock</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4">Modifié</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($products as $product)
                            <tr class="text-slate-700 dark:text-slate-300">
                                <td class="px-6 py-4">
                                    <input type="checkbox" class="rounded border-slate-300">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $product->image_url ?? asset('images/placeholder-product.jpg') }}"
                                            alt="" class="h-12 w-12 rounded-xl object-cover">
                                        <div>
                                            <p class="font-semibold text-slate-900 dark:text-white">{{ $product->name }}</p>
                                            <p class="text-xs text-slate-400">SKU: {{ $product->sku ?? '—' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-300">
                                    {{ number_format($product->price, 0, ',', ' ') }}
                                    {{ config('shop.currency', 'FCFA') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="text-sm font-semibold text-emerald-500">{{ $product->stock ?? '—' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusStyles = [
                                            'draft' => 'bg-slate-100 text-slate-500',
                                            'published' => 'bg-emerald-50 text-emerald-600',
                                            'archived' => 'bg-slate-200 text-slate-600',
                                        ];
                                    @endphp
                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$product->status] ?? 'bg-slate-100 text-slate-500' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    {{ $product->updated_at?->diffForHumans() ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700">
                                            ✏️
                                        </a>
                                        <button type="button"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-red-200 hover:text-red-600 dark:border-slate-700">
                                            🗑️
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="px-6 py-16 text-center text-sm text-slate-500 dark:text-slate-400">
                                    Aucun produit ne correspond à ces filtres.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div
                class="flex flex-col gap-3 border-t border-slate-200 px-6 py-4 text-sm text-slate-500 dark:border-slate-800 md:flex-row md:items-center md:justify-between">
                <div>
                    Affichage {{ $products->firstItem() }} - {{ $products->lastItem() }} sur {{ $products->total() }}
                    produits
                </div>
                <div>
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
