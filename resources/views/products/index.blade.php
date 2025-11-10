@extends('layouts.app')

@section('content')
    @php
        $promotions = $products->take(6);
        $recent = $products->sortByDesc('created_at')->take(6);
        $bestSellers = $products->sortBy('created_at')->take(6);
    @endphp

    <section
        class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-slate-900 via-blue-900 to-slate-800 px-6 py-14 text-white shadow-xl">
        <div class="absolute -top-28 right-10 h-72 w-72 rounded-full bg-blue-500/30 blur-3xl"></div>
        <div class="absolute -bottom-32 left-6 h-80 w-80 rounded-full bg-sky-400/20 blur-3xl"></div>
        <div class="relative z-10 grid items-center gap-10 lg:grid-cols-[1.1fr,0.9fr]">
            <div class="space-y-6 p-4">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-white/20 px-3 py-1 text-[11px] uppercase tracking-[0.35em]">
                    Boutique Electronix
                </span>
                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl">
                    Commandez votre ordinateur idéal en 1 clic via WhatsApp
                </h1>
                <p class="max-w-2xl text-sm sm:text-base text-slate-100/80">
                    {{ config('app.name') }} est votre boutique premium pour laptops, desktop PC et accessoires. Catalogue
                    filtrable, paiement mobile, WhatsApp instantané. Passez commande en moins de 60 secondes.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="https://wa.me/{{ config('shop.whatsapp_number') }}?text=Je%20souhaite%20commander%20un%20ordinateur%20depuis%20la%20boutique"
                        target="_blank" rel="noopener"
                        class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-200">
                        Commander via WhatsApp
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="#shop"
                        class="inline-flex items-center gap-2 rounded-full border border-white/20 px-4 py-2 text-sm font-semibold text-white transition hover:border-white/40">
                        Voir les ordinateurs
                    </a>
                </div>
                <div class="grid gap-6 text-sm text-slate-100/80 sm:grid-cols-3">
                    <div
                        class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur transition hover:border-white/20">
                        <dt class="text-xs uppercase tracking-[0.3em] text-white/70">Catalogue</dt>
                        <dd class="mt-2 text-2xl font-semibold text-white">{{ $products->count() }}+ produits</dd>
                        <dd class="mt-1 text-xs text-slate-100/70">Laptops, desktop, workstations, gaming, Mac.</dd>
                    </div>
                    <div
                        class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur transition hover:border-white/20">
                        <dt class="text-xs uppercase tracking-[0.3em] text-white/70">Catégories</dt>
                        <dd class="mt-2 text-2xl font-semibold text-white">{{ $categories->count() }} univers</dd>
                        <dd class="mt-1 text-xs text-slate-100/70">Filtres : Marque, génération, RAM, SSD, usage.</dd>
                    </div>
                    <div
                        class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur transition hover:border-white/20">
                        <dt class="text-xs uppercase tracking-[0.3em] text-white/70">Offre spéciale</dt>
                        <dd class="mt-2 text-2xl font-semibold text-white" data-countdown-target>Chargement...</dd>
                        <dd class="mt-1 text-xs text-slate-100/70">Promo spéciale livraison/installation incluses.</dd>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="categories" class="mt-12 space-y-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="md:max-w-lg">
                <h2 class="text-2xl font-semibold text-slate-900">Explorer par univers</h2>
                <p class="text-sm text-slate-500">Filtres intelligents : marque, génération, RAM, SSD, usage, condition.</p>
            </div>
            <a href="https://wa.me/{{ config('shop.whatsapp_number') }}?text=Je%20souhaite%20un%20catalogue%20complet%20des%20ordinateurs"
                target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900">
                Recevoir le catalogue WhatsApp
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $category->name }}</h3>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                            {{ $category->products_count }} produits
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">
                        Configurations optimisées (RAM, SSD, GPU) pour un usage {{ strtolower($category->name) }}.
                    </p>
                    <div
                        class="mt-6 flex items-center justify-between text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">
                        <span>Voir les modèles</span>
                        <span class="text-blue-500 transition group-hover:translate-x-1">→</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section id="promotions" class="mt-16 space-y-10">
        <div class="grid gap-6 lg:grid-cols-[1.2fr,0.8fr]">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">🔥 Promotions du moment</h2>
                <p class="text-sm text-slate-500">Micro-interactions, offres packagées, paiement mobile &amp; livraison
                    express.</p>
            </div>
            <div class="flex flex-wrap items-center justify-end gap-3 text-xs">
                <span class="product-tag bg-emerald-500/10 text-emerald-600">-15% sur les bundles</span>
                <span class="product-tag">Garantie 12 mois</span>
            </div>
        </div>
        <div class="horizontal-scroll-snap scrollbar-thin">
            @foreach ($promotions as $product)
                <article
                    class="flex h-full w-64 flex-col justify-between gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                    <div class="space-y-4">
                        <div class="relative h-40 w-full overflow-hidden rounded-2xl bg-slate-100">
                            <img src="{{ $product->image ? asset('uploads/' . $product->image) : asset('uploads/image.png') }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover transition duration-500 hover:scale-105">
                            <span
                                class="absolute left-3 top-3 rounded-full bg-emerald-500 px-3 py-1 text-[11px] font-semibold text-white">-10%</span>
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ $product->name }}</h3>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">
                                {{ $product->category?->name ?? 'Tech' }}
                            </p>
                        </div>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            {{ \Illuminate\Support\Str::limit(strip_tags($product->description), 90) }}
                        </p>
                    </div>
                    <div class="space-y-3">
                        <p class="text-lg font-semibold text-blue-600">
                            {{ number_format($product->price, 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}
                        </p>
                        <a href="https://wa.me/{{ config('shop.whatsapp_number') }}?text=Je%20souhaite%20profiter%20de%20la%20promo%20{{ urlencode($product->name) }}"
                            target="_blank" rel="noopener"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-600">
                            Commander via WhatsApp
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="flex flex-col gap-6 lg:grid lg:grid-cols-[1.4fr,0.6fr]">
            <div
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white">🆕 Produits récents</h3>
                    <a href="#shop" class="text-sm font-semibold text-blue-600 hover:underline">Voir tout</a>
                </div>

                <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($recent as $product)
                        <article
                            class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900/60">
                            <div class="relative h-40 overflow-hidden bg-slate-100">
                                <img src="{{ $product->image ? asset('uploads/' . $product->image) : asset('uploads/image.png') }}"
                                    alt="{{ $product->name }}"
                                    class="h-full w-full object-cover transition duration-500 hover:scale-105">
                                <span
                                    class="absolute left-3 top-3 rounded-full bg-blue-600 px-3 py-1 text-[10px] font-semibold text-white">Nouveau</span>
                            </div>
                            <div class="flex flex-1 flex-col gap-3 p-4">
                                <div class="space-y-1">
                                    <h4 class="text-sm font-semibold text-slate-900 dark:text-white">{{ $product->name }}
                                    </h4>
                                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">
                                        {{ $product->category?->name ?? 'Tech' }}
                                    </p>
                                </div>
                                <p class="line-clamp-3 text-xs text-slate-500 dark:text-slate-400">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($product->description), 90) }}
                                </p>
                                <div class="mt-auto space-y-2">
                                    <p class="text-sm font-semibold text-blue-600">
                                        {{ number_format($product->price, 0, ',', ' ') }}
                                        {{ config('shop.currency', 'FCFA') }}
                                    </p>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('products.show', $product) }}"
                                            class="inline-flex flex-1 items-center justify-center rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                                            Voir détails
                                        </a>
                                        <a href="https://wa.me/{{ config('shop.whatsapp_number') }}?text=Je%20souhaite%20acheter%20{{ urlencode($product->name) }}"
                                            target="_blank" rel="noopener"
                                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-emerald-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-600">
                                            WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white">⭐ Meilleures ventes</h3>
                    <a href="#shop" class="text-sm font-semibold text-blue-600 hover:underline">Découvrir</a>
                </div>
                <div class="horizontal-scroll-snap scrollbar-thin">
                    @foreach ($bestSellers as $product)
                        <div
                            class="flex h-full w-56 flex-col rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/60">
                            <img src="{{ $product->image ? asset('uploads/' . $product->image) : asset('uploads/image.png') }}"
                                alt="{{ $product->name }}" class="h-32 w-full rounded-xl object-cover">
                            <div class="mt-4 space-y-1">
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $product->name }}</p>
                                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Ventes +120/mois</p>
                                <p class="text-sm font-semibold text-blue-600">
                                    {{ number_format($product->price, 0, ',', ' ') }}
                                    {{ config('shop.currency', 'FCFA') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="shop" class="mt-16 space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="md:max-w-lg">
                <h2 class="text-2xl font-semibold text-slate-900">Magasin express</h2>
                <p class="text-sm text-slate-500">Choisissez votre ordinateur, commandez en un clic via WhatsApp.</p>
            </div>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:items-center sm:justify-end">
                <form action="{{ route('products.index') }}" method="GET"
                    class="flex w-full items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-900 md:w-80">
                    <input type="text" name="q" value="{{ request('q') }}"
                        class="flex-1 bg-transparent text-slate-700 placeholder:text-slate-400 focus:outline-none dark:text-slate-200"
                        placeholder="Recherche : ProBook, i7, 16Go RAM..." />
                    <button type="submit"
                        class="hidden rounded-full bg-blue-600 px-3 py-1 text-xs font-semibold text-white md:inline-flex">OK</button>
                </form>
                <div
                    class="flex items-center gap-1 self-start rounded-full border border-slate-200 bg-white p-1 text-xs font-semibold text-slate-500 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <button type="button" data-view-toggle="grid"
                        class="rounded-full px-4 py-2 transition hover:text-blue-600">Grille</button>
                    <button type="button" data-view-toggle="list"
                        class="rounded-full px-4 py-2 transition hover:text-blue-600">Liste</button>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 text-xs">
            <span class="product-tag">RAM 16 Go+</span>
            <span class="product-tag">SSD NVMe</span>
            <span class="product-tag">Portable léger</span>
            <span class="product-tag bg-blue-100 text-blue-600">Paiement Wave disponible</span>
        </div>

        @if ($products->isEmpty())
            <div
                class="rounded-xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-base font-medium text-slate-600 dark:text-slate-300">Aucun produit disponible pour le
                    moment. Revenez bientôt !</p>
            </div>
        @else
            <div class="product-grid grid-view" data-product-grid>
                @foreach ($products as $product)
                    <article
                        class="product-card group flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-2xl dark:border-slate-800 dark:bg-slate-900">
                        <div
                            class="product-card-image relative aspect-[4/3] overflow-hidden bg-slate-100 dark:bg-slate-800">
                            <img src="{{ $product->image ? asset('uploads/' . $product->image) : asset('uploads/image.png') }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                            <div class="absolute left-4 top-4 flex items-center gap-2">
                                @if ($product->category)
                                    <span
                                        class="rounded-full bg-white/80 px-3 py-1 text-xs font-semibold text-slate-700 backdrop-blur dark:bg-slate-900/70 dark:text-slate-200">
                                        {{ $product->category->name }}
                                    </span>
                                @endif
                                <span class="rounded-full bg-blue-500/90 px-3 py-1 text-xs font-semibold text-white">
                                    WhatsApp Ready
                                </span>
                            </div>
                            <button type="button" aria-label="Ajouter à la wishlist"
                                class="absolute right-4 top-4 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/80 text-slate-600 shadow hover:text-blue-600 dark:bg-slate-900/70 dark:text-slate-200">
                                ❤️
                            </button>
                            <button type="button" data-quick-view-trigger data-product-title="{{ $product->name }}"
                                data-product-description="{{ \Illuminate\Support\Str::limit(strip_tags($product->description), 160) }}"
                                data-product-price="{{ number_format($product->price, 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}"
                                data-product-category="{{ $product->category?->name ?? 'Catalogue général' }}"
                                data-product-image="{{ $product->image ? asset('uploads/' . $product->image) : asset('uploads/image.png') }}"
                                data-product-link="{{ route('products.show', $product) }}"
                                class="absolute inset-x-6 bottom-4 hidden items-center justify-center rounded-full bg-white/90 py-2 text-xs font-semibold text-blue-600 shadow group-hover:flex">
                                Aperçu rapide
                            </button>
                        </div>
                        <div class="product-card-body flex flex-1 flex-col gap-4 p-6">
                            <div class="space-y-1">
                                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $product->name }}</h3>
                                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">
                                    Livraison 48h • Support Expert
                                </p>
                            </div>
                            <p class="line-clamp-3 text-sm text-slate-600 dark:text-slate-300">
                                {{ \Illuminate\Support\Str::limit(strip_tags($product->description), 140) }}
                            </p>
                            <div class="mt-auto space-y-3">
                                <div class="flex items-center justify-between">
                                    <p class="text-2xl font-bold text-blue-600">
                                        {{ number_format($product->price, 0, ',', ' ') }}
                                        {{ config('shop.currency', 'FCFA') }}
                                    </p>
                                    <span
                                        class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                                        Stock sécurisé
                                    </span>
                                </div>
                                <div class="grid gap-3 md:grid-cols-2">
                                    <a href="{{ route('products.show', $product) }}"
                                        class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900 dark:border-slate-700 dark:text-slate-300">
                                        Détails & Specs
                                    </a>
                                    <form action="{{ route('cart.store', $product) }}" method="POST" class="w-full">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                                            Ajouter au panier
                                            <span aria-hidden="true">+</span>
                                        </button>
                                    </form>
                                </div>
                                <a href="https://wa.me/{{ config('shop.whatsapp_number') }}?text=Je%20souhaite%20acheter%20{{ urlencode($product->name) }}"
                                    target="_blank" rel="noopener"
                                    class="inline-flex items-center justify-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-600 transition hover:bg-blue-100 dark:border-blue-500/40 dark:bg-blue-500/10 dark:text-blue-400">
                                    Commander via WhatsApp
                                    <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section id="support"
        class="mt-16 grid gap-6 rounded-3xl border border-slate-200 bg-white p-6 text-sm text-slate-600 shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 lg:grid-cols-[1.2fr,0.8fr]">
        <div class="space-y-3">
            <h2 class="text-2xl font-semibold text-slate-900 dark:text-white">Support rapide</h2>
            <p>Besoin d'une recommandation ou d'un devis express ? Contactez-nous et recevez une réponse en quelques
                minutes.</p>
            <div class="flex flex-wrap gap-3 text-xs">
                <span class="product-tag">WhatsApp Business 7j/7</span>
                <span class="product-tag">Livraison Dakar & régions</span>
                <span class="product-tag">Paiement Mobile Money</span>
            </div>
        </div>
        <div class="grid gap-3">
            <a href="https://wa.me/{{ config('shop.whatsapp_number') }}?text=Bonjour%2C%20je%20souhaite%20de%20l'aide%20pour%20ma%20commande"
                target="_blank" rel="noopener"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-600">
                Discuter sur WhatsApp
                <span aria-hidden="true">→</span>
            </a>
            <a href="tel:+221771244151"
                class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-white dark:border-slate-700 dark:text-slate-300">
                Appeler le magasin
            </a>
        </div>
    </section>
@endsection
