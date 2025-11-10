@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <section
            class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-r from-slate-900 via-blue-900 to-slate-800 px-6 py-10 text-white shadow-xl">
            <div class="absolute -top-24 left-1/2 h-64 w-64 -translate-x-1/2 rounded-full bg-blue-500/30 blur-3xl"></div>
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-6">
                <div class="space-y-4">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/20 px-4 py-1 text-xs uppercase tracking-[0.35em]">
                        Étape 2/3
                    </span>
                    <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Panier & Pré-validation</h1>
                    <p class="max-w-2xl text-sm text-slate-100/80">
                        Ajustez vos produits avant de finaliser. Vous pourrez confirmer la commande et être redirigé vers
                        WhatsApp
                        pour un suivi instantané avec notre équipe.
                    </p>
                </div>
                <div class="grid gap-2 text-sm text-slate-100/80">
                    <p><span class="font-semibold text-white">Support :</span> WhatsApp Business 7j/7</p>
                    <p><span class="font-semibold text-white">Livraison :</span> Dakar & régions sous 48h</p>
                </div>
            </div>
        </section>

        <div class="grid gap-8 xl:grid-cols-[1.6fr,0.9fr]">
            <section class="space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900 dark:text-white">Résumé des articles</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Modifiez les quantités, supprimez ou
                            poursuivez vos achats.</p>
                    </div>
                    @if ($items->isNotEmpty())
                        <form action="{{ route('cart.clear') }}" method="POST"
                            onsubmit="return confirm('Vider le panier ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white px-4 py-2 text-sm font-semibold text-red-500 transition hover:border-red-200 hover:bg-red-50">
                                <span aria-hidden="true">🗑️</span> Vider le panier
                            </button>
                        </form>
                    @endif
                </div>

                @if ($items->isEmpty())
                    <div
                        class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-base font-medium text-slate-600 dark:text-slate-300">Votre panier est vide.</p>
                        <a href="{{ route('products.index') }}"
                            class="mt-4 inline-flex items-center gap-2 rounded-full bg-blue-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                            Explorer la boutique
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($items as $item)
                            @php
                                $product = $item['product'];
                                $quantity = $item['quantity'];
                            @endphp
                            <article
                                class="flex flex-col gap-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-blue-200 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 md:flex-row md:items-center md:justify-between">
                                <div class="flex flex-1 items-center gap-5">
                                    <img src="{{ $product->image ? asset('uploads/' . $product->image) : asset('uploads/image.png') }}"
                                        alt="{{ $product->name }}" class="h-24 w-24 rounded-2xl object-cover">
                                    <div class="space-y-1">
                                        <a href="{{ route('products.show', $product) }}"
                                            class="text-base font-semibold text-slate-900 transition hover:text-blue-600 dark:text-white">
                                            {{ $product->name }}
                                        </a>
                                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">
                                            {{ $product->category?->name ?? 'Catalogue général' }}
                                        </p>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">
                                            Prix unitaire : {{ number_format($product->price, 0, ',', ' ') }}
                                            {{ config('shop.currency', 'FCFA') }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="flex flex-1 flex-col items-start gap-4 md:flex-row md:items-center md:justify-end">
                                    <form action="{{ route('cart.update', $product) }}" method="POST"
                                        class="flex flex-wrap items-center gap-2 rounded-full border border-slate-200 px-2 py-1 shadow-sm dark:border-slate-700">
                                        @csrf
                                        @method('PATCH')
                                        <label for="quantity-{{ $product->id }}" class="sr-only">Quantité</label>
                                        <input id="quantity-{{ $product->id }}" type="number" name="quantity"
                                            value="{{ $quantity }}" min="0" max="99"
                                            class="w-20 rounded-full border border-transparent px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:bg-slate-900 dark:text-slate-200">
                                        <button type="submit"
                                            class="inline-flex items-center justify-center rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-600 transition hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                                            Mettre à jour
                                        </button>
                                    </form>
                                    <div class="text-right">
                                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Total</p>
                                        <p class="text-lg font-semibold text-slate-900 dark:text-white">
                                            {{ number_format($item['total'], 0, ',', ' ') }}
                                            {{ config('shop.currency', 'FCFA') }}
                                        </p>
                                    </div>
                                    <form action="{{ route('cart.destroy', $product) }}" method="POST"
                                        onsubmit="return confirm('Supprimer cet article ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-full border border-transparent px-3 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-red-600 transition hover:bg-red-50 dark:hover:bg-red-500/10">
                                            Retirer
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
