@extends('layouts.app')

@section('content')
    <div class="grid gap-12 lg:grid-cols-[1.15fr,0.85fr]">
        <div class="space-y-6">
            <div
                class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <img src="{{ $product->image ? asset('uploads/' . $product->image) : asset('uploads/image.png') }}"
                    alt="{{ $product->name }}" class="h-full w-full object-cover">
                <div class="absolute left-6 top-6 flex items-center gap-3">
                    <a href="{{ route('products.index') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/20 px-4 py-2 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/30">
                        <span aria-hidden="true">&larr;</span>
                        Boutique
                    </a>
                    @if ($product->category)
                        <span class="rounded-full bg-blue-600/90 px-3 py-1 text-xs font-semibold text-white">
                            {{ $product->category->name }}
                        </span>
                    @endif
                </div>
                <div
                    class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-slate-950/85 to-transparent p-6 text-sm text-white">
                    <p class="uppercase tracking-[0.3em] text-[11px] text-white/70">Commande WhatsApp</p>
                    <p class="text-sm font-medium text-white/90">Message pré-rempli avec résumé panier & coordonnées.</p>
                </div>
            </div>

            <section
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Points forts</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div
                        class="rounded-2xl border border-slate-200/70 bg-slate-50 p-4 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-500">Support</p>
                        <p class="mt-2 font-medium text-slate-900 dark:text-white">WhatsApp 7j/7 • Assistance déploiement
                        </p>
                    </div>
                    <div
                        class="rounded-2xl border border-slate-200/70 bg-slate-50 p-4 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-500">Performance</p>
                        <p class="mt-2 font-medium text-slate-900 dark:text-white">Configurations optimisées selon vos
                            usages (Gaming, Pro, Bureautique)</p>
                    </div>
                    <div
                        class="rounded-2xl border border-slate-200/70 bg-slate-50 p-4 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-500">Intégrations</p>
                        <p class="mt-2 font-medium text-slate-900 dark:text-white">SSO Google / Microsoft (formule Premium)
                        </p>
                    </div>
                    <div
                        class="rounded-2xl border border-slate-200/70 bg-slate-50 p-4 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-500">Logistique</p>
                        <p class="mt-2 font-medium text-slate-900 dark:text-white">Livraison express, installation &
                            formation</p>
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-8">
            <div class="space-y-3">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-blue-600">
                    Nouveau
                </span>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white">{{ $product->name }}</h1>
                <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-300">
                    <span
                        class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-600 dark:bg-amber-500/10 dark:text-amber-300">
                        ⭐ {{ number_format($product->rating ?? 4.8, 1) }} / 5
                    </span>
                    <span class="text-xs uppercase tracking-[0.3em] text-slate-400">
                        {{ $product->category?->name ?? 'Catalogue général' }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 dark:text-slate-300">Livré prêt à l'emploi avec sauvegarde cloud et
                    tutoriel vidéo.</p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Prix</p>
                    <span
                        class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-300">
                        Garantie satisfait ou remboursé 30 jours
                    </span>
                </div>
                <p class="mt-2 text-3xl font-semibold text-blue-600">
                    {{ number_format($product->price, 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}
                </p>
                <ul class="mt-4 flex flex-wrap gap-3 text-xs text-slate-500 dark:text-slate-300">
                    <li class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 dark:bg-slate-800">
                        🚚 Livraison express 48h
                    </li>
                    <li class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 dark:bg-slate-800">
                        🛠️ Installation & formation
                    </li>
                    <li class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 dark:bg-slate-800">
                        🔒 Paiement sécurisé
                    </li>
                </ul>
            </div>

            <div
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500 dark:text-slate-300">Description
                </p>
                <p class="whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ $product->description }}
                </p>
            </div>

            <div
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Spécifications techniques</h2>
                @php
                    $specs = collect([
                        'Référence' => $product->sku ?? 'SKU-' . str_pad((string) $product->id, 5, '0', STR_PAD_LEFT),
                        'Catégorie' => $product->category?->name ?? 'Catalogue général',
                        'État' => $product->condition ?? 'Neuf',
                        'Stock' => $product->stock ?? 'Disponible',
                    ]);
                @endphp
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-slate-600 dark:text-slate-300">
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach ($specs as $label => $value)
                                <tr>
                                    <th
                                        class="whitespace-nowrap py-2 pr-4 text-left text-xs uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500">
                                        {{ $label }}
                                    </th>
                                    <td class="py-2 text-slate-700 dark:text-slate-200">{{ $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <form action="{{ route('cart.store', $product) }}" method="POST"
                class="space-y-4 rounded-3xl border border-blue-100 bg-blue-50 p-6 shadow-sm dark:border-blue-500/30 dark:bg-blue-500/10">
                @csrf
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-blue-600">Ajouter au panier</p>
                    <p class="mt-2 text-sm text-blue-700 dark:text-blue-200">
                        Ajoutez ce produit à votre panier pour finaliser via WhatsApp ou compléter votre sélection.
                    </p>
                </div>
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    <span>Ajouter au panier</span>
                    <span aria-hidden="true">+</span>
                </button>
                <a href="https://wa.me/{{ config('shop.whatsapp_number') }}?text=Je%20souhaite%20acheter%20{{ urlencode($product->name) }}"
                    target="_blank" rel="noopener"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-blue-200 bg-white px-6 py-3 text-sm font-semibold text-blue-600 transition hover:bg-blue-50 dark:border-blue-500/40 dark:bg-blue-500/10 dark:text-blue-200">
                    Commander via WhatsApp
                    <span aria-hidden="true">→</span>
                </a>
            </form>

            <div
                class="space-y-3 rounded-3xl border border-slate-200 bg-white p-6 text-sm text-slate-600 shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Confiance & Livraison</h3>
                <ul class="space-y-2">
                    <li>✅ Produits testés &amp; certifiés</li>
                    <li>🛡️ Garantie 12 mois pièces &amp; main d'œuvre</li>
                    <li>🚀 Support WhatsApp instantané 7j/7</li>
                    <li>⚙️ Intégration SSO disponible (Formule Premium)</li>
                </ul>
            </div>
        </aside>
    </div>

    <section class="mt-16 space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-slate-900 dark:text-white">Produits similaires</h2>
            <a href="{{ route('products.index') }}#boutique"
                class="text-sm font-semibold text-blue-600 hover:underline">Voir toute la boutique</a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($product->category?->products->where('id', '!=', $product->id)->take(4) ?? collect() as $related)
                <a href="{{ route('products.show', $related) }}"
                    class="flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                    <img src="{{ $related->image ? asset('uploads/' . $related->image) : asset('uploads/image.png') }}"
                        alt="{{ $related->name }}" class="h-48 w-full object-cover">
                    <div class="space-y-2 p-5">
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $related->name }}</p>
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $related->category?->name }}</p>
                        <p class="text-sm font-semibold text-blue-600">
                            {{ number_format($related->price, 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}
                        </p>
                    </div>
                </a>
            @empty
                <p class="text-sm text-slate-500">Aucun produit similaire pour le moment.</p>
            @endforelse
        </div>
    </section>
@endsection
