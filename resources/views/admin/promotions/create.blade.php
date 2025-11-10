@extends('layouts.admin')

@section('content')
    @php
        $isEditing = isset($promotion);
    @endphp
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('admin.promotions.index') }}" class="hover:text-blue-600">Promotions</a>
                    <span>/</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">
                        {{ $isEditing ? 'Modifier une promotion' : 'Nouvelle promotion' }}
                    </span>
                </nav>
                <h1 class="mt-2 text-2xl font-semibold text-slate-900 dark:text-white">
                    {{ $isEditing ? 'Modifier la promotion' : 'Créer une promotion' }}
                </h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.promotions.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Annuler
                </a>
                <button form="promotion-form" type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    {{ $isEditing ? 'Mettre à jour' : 'Enregistrer' }}
                </button>
            </div>
        </div>

        <form id="promotion-form"
            action="{{ $isEditing ? route('admin.promotions.update', ['promotion' => $promotion->id ?? request('promotion')]) : route('admin.promotions.store') }}"
            method="POST" class="grid gap-6 lg:grid-cols-[1.1fr,0.9fr]">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <section
                class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow dark:border-slate-800 dark:bg-slate-900">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Nom</label>
                        <input type="text" name="name" value="{{ old('name', $promotion->name ?? '') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Code promo</label>
                        <input type="text" name="code" value="{{ old('code', $promotion->code ?? '') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm uppercase focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Type</label>
                        @php
                            $valueType = old('value_type', $promotion->value_type ?? 'percent');
                        @endphp
                        <select name="value_type"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                            <option value="percent" @selected($valueType === 'percent')>Pourcentage</option>
                            <option value="amount" @selected($valueType === 'amount')>Montant fixe</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Valeur</label>
                        <input type="number" step="0.01" name="value"
                            value="{{ old('value', $promotion->value ?? '') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Description</label>
                    <textarea name="description" rows="4"
                        class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ old('description', $promotion->description ?? '') }}</textarea>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Date de début</label>
                        <input type="datetime-local" name="starts_at"
                            value="{{ old('starts_at', optional($promotion->starts_at ?? null)->format('Y-m-d\TH:i')) }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Date de fin</label>
                        <input type="datetime-local" name="ends_at"
                            value="{{ old('ends_at', optional($promotion->ends_at ?? null)->format('Y-m-d\TH:i')) }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                </div>

                <div class="grid gap-4 lg:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Catégories</label>
                        <select name="categories[]" multiple
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                            @php
                                $selectedCategories = collect(
                                    old('categories', $promotion->categories?->pluck('id')->all() ?? []),
                                );
                            @endphp
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($selectedCategories->contains($category->id))>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-xs text-slate-400">Maintenir CTRL/CMD pour multi-sélectionner.</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Produits</label>
                        <select name="products[]" multiple
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                            @php
                                $selectedProducts = collect(
                                    old('products', $promotion->products?->pluck('id')->all() ?? []),
                                );
                            @endphp
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected($selectedProducts->contains($product->id))>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Utilisations
                            max</label>
                        <input type="number" name="usage_limit"
                            value="{{ old('usage_limit', $promotion->usage_limit ?? '') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Montant
                            minimum</label>
                        <input type="number" name="minimum_amount"
                            value="{{ old('minimum_amount', $promotion->minimum_amount ?? '') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                </div>
            </section>

            <aside
                class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <section class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Prévisualisation</h2>
                    <div
                        class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-slate-800 dark:bg-slate-900/60 dark:text-slate-300">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Résumé</p>
                        <ul class="mt-3 space-y-2">
                            <li>Réduction : <span class="font-semibold text-blue-600 dark:text-blue-300"
                                    x-text="document.querySelector('[name=value]').value || '—'"></span></li>
                            <li>Valable du <span x-text="document.querySelector('[name=starts_at]').value || '—'"></span> au
                                <span x-text="document.querySelector('[name=ends_at]').value || '—'"></span>
                            </li>
                            <li>Usage max : <span
                                    x-text="document.querySelector('[name=usage_limit]').value || 'Illimité'"></span></li>
                        </ul>
                    </div>
                </section>

                <section class="space-y-3">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Visibilité</h2>
                    <label
                        class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                        <span>
                            Promotion active
                            <p class="text-xs text-slate-400">Visible sur la boutique et dans le panier.</p>
                        </span>
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                    </label>
                    <label
                        class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                        <span>
                            Appliquer automatiquement
                            <p class="text-xs text-slate-400">S’applique dès que les conditions sont remplies.</p>
                        </span>
                        <input type="checkbox" name="is_auto" value="1" @checked(old('is_auto'))>
                    </label>
                </section>

                <section class="space-y-3">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Canaux</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['Boutique', 'Panier', 'WhatsApp', 'Landing'] as $channel)
                            <label
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                                <input type="checkbox" name="channels[]" value="{{ Str::slug($channel) }}">
                                {{ $channel }}
                            </label>
                        @endforeach
                    </div>
                </section>
            </aside>
        </form>
    </div>
@endsection
