@extends('layouts.app')

@section('content')
    <div class="space-y-10">
        <section
            class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-r from-blue-600 via-slate-900 to-slate-900 px-6 py-12 text-white shadow-xl">
            <div class="absolute -right-12 top-0 h-56 w-56 rounded-full bg-white/10 blur-3xl"></div>
            <div class="relative z-10 grid gap-6 lg:grid-cols-[1.2fr,0.8fr]">
                <div class="space-y-4">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/20 px-4 py-1 text-xs uppercase tracking-[0.35em]">
                        Étape 3/3
                    </span>
                    <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Finaliser la commande</h1>
                    <p class="max-w-2xl text-sm text-slate-100/80">
                        Confirmez vos informations et laissez-nous orchestrer la suite. Vous serez redirigé vers WhatsApp
                        avec un message pré-rempli pour validation et paiement sécurisé (Wave, PayTech, cash).
                    </p>
                </div>
                <dl class="grid gap-4 text-sm text-slate-100/80 sm:grid-cols-2">
                    <div>
                        <dt class="uppercase tracking-[0.3em] text-xs text-slate-200/70">Support premium</dt>
                        <dd class="mt-2 text-lg font-semibold text-white">WhatsApp Business • 7j/7</dd>
                    </div>
                    <div>
                        <dt class="uppercase tracking-[0.3em] text-xs text-slate-200/70">Paiement</dt>
                        <dd class="mt-2 text-lg font-semibold text-white">Wave • PayTech • Virement</dd>
                    </div>
                </dl>
            </div>
        </section>

        <div class="grid gap-8 lg:grid-cols-[1.1fr,0.9fr]">
            <section
                class="space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="space-y-2">
                    <h2 class="text-xl font-semibold text-slate-900 dark:text-white">Coordonnées client</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Livraison express, installation et support sont
                        personnalisés selon ces informations.</p>
                </div>

                <form action="{{ route('checkout.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="space-y-1">
                        <label for="customer_name" class="text-sm font-medium text-slate-700 dark:text-slate-200">Nom
                            complet</label>
                        <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}"
                            required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200">
                        @error('customer_name')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="space-y-1">
                            <label for="customer_phone"
                                class="text-sm font-medium text-slate-700 dark:text-slate-200">Téléphone</label>
                            <input id="customer_phone" name="customer_phone" type="text"
                                value="{{ old('customer_phone') }}" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200">
                            @error('customer_phone')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="space-y-1">
                            <label for="customer_address"
                                class="text-sm font-medium text-slate-700 dark:text-slate-200">Zone de livraison</label>
                            <input id="customer_address" name="customer_address" type="text"
                                value="{{ old('customer_address') }}" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200">
                            @error('customer_address')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="notes" class="text-sm font-medium text-slate-700 dark:text-slate-200">Instructions
                            additionnelles (optionnel)</label>
                        <textarea id="notes" name="notes" rows="4"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div
                        class="rounded-2xl border border-blue-100 bg-blue-50 px-4 py-4 text-sm text-blue-900 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-200">
                        Nous générons un message WhatsApp regroupant vos produits, coordonnées et notes. Vous pouvez
                        l’ajuster avant envoi.
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Confirmer la commande
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
            </section>

            <aside class="space-y-6">
                <div
                    class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Résumé du panier</h2>
                        <span
                            class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600 dark:bg-blue-500/10 dark:text-blue-200">
                            {{ $items->count() }} articles
                        </span>
                    </div>
                    <div class="mt-4 space-y-4">
                        @foreach ($items as $item)
                            @php
                                $product = $item['product'];
                            @endphp
                            <div
                                class="flex items-center gap-4 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 dark:border-slate-800 dark:bg-slate-900/60">
                                <img src="{{ $product->image ? asset('uploads/' . $product->image) : asset('uploads/image.png') }}"
                                    alt="{{ $product->name }}" class="h-16 w-16 rounded-xl object-cover">
                                <div class="flex-1 space-y-1">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $product->name }}
                                    </p>
                                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">
                                        {{ $product->category?->name }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Quantité :
                                        {{ $item['quantity'] }}</p>
                                </div>
                                <div class="text-sm font-semibold text-slate-900 dark:text-white">
                                    {{ number_format($item['total'], 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div
                        class="mt-6 space-y-3 rounded-2xl border border-slate-100 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                        <div class="flex items-center justify-between text-sm text-slate-600 dark:text-slate-300">
                            <span>Sous-total</span>
                            <span>{{ number_format($grandTotal, 0, ',', ' ') }}
                                {{ config('shop.currency', 'FCFA') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm text-slate-600 dark:text-slate-300">
                            <span>Livraison (estimée)</span>
                            <span>Incluse Dakar</span>
                        </div>
                        <div class="flex items-center justify-between text-sm font-semibold text-slate-900 dark:text-white">
                            <span>Total</span>
                            <span>{{ number_format($grandTotal, 0, ',', ' ') }}
                                {{ config('shop.currency', 'FCFA') }}</span>
                        </div>
                    </div>
                </div>

                <div
                    class="space-y-3 rounded-3xl border border-blue-100 bg-blue-50 p-6 text-sm text-blue-900 shadow-sm dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-200">
                    <h3 class="font-semibold">Comment ça marche ?</h3>
                    <ul class="mt-3 space-y-2 text-blue-800 dark:text-blue-100">
                        <li>1. Remplissez vos informations et confirmez.</li>
                        <li>2. Un message WhatsApp pré-rempli s’ouvre pour validation.</li>
                        <li>3. Nous planifions livraison, installation et support.</li>
                    </ul>
                    <p class="text-xs text-blue-700 dark:text-blue-200">
                        Formule Premium : intégration SSO (Google, Microsoft) et automatisations CRM disponibles sur devis.
                    </p>
                </div>
            </aside>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="space-y-10">
        <section
            class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-r from-blue-600 via-slate-900 to-slate-900 px-6 py-12 text-white shadow-xl">
            <div class="absolute -right-12 top-0 h-56 w-56 rounded-full bg-white/10 blur-3xl"></div>
            <div class="relative z-10 grid gap-6 lg:grid-cols-[1.2fr,0.8fr]">
                <div class="space-y-4">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/20 px-4 py-1 text-xs uppercase tracking-[0.35em]">
                        Étape 3/3
                    </span>
                    <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Finaliser la commande</h1>
                    <p class="max-w-2xl text-sm text-slate-100/80">
                        Confirmez vos informations et laissez-nous orchestrer la suite. Vous serez redirigé vers WhatsApp
                        avec un message pré-rempli pour validation et paiement sécurisé.
                    </p>
                </div>
                <dl class="grid gap-4 text-sm text-slate-100/80 sm:grid-cols-2">
                    <div>
                        <dt class="uppercase tracking-[0.3em] text-xs text-slate-200/70">Support premium</dt>
                        <dd class="mt-2 text-lg font-semibold text-white">WhatsApp Business • 7j/7</dd>
                    </div>
                    <div>
                        <dt class="uppercase tracking-[0.3em] text-xs text-slate-200/70">Paiement</dt>
                        <dd class="mt-2 text-lg font-semibold text-white">Wave • PayTech • Virement</dd>
                    </div>
                </dl>
            </div>
        </section>

        <div class="grid gap-8 lg:grid-cols-[1.1fr,0.9fr]">
            <section class="space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <div class="space-y-2">
                    <h2 class="text-xl font-semibold text-slate-900">Coordonnées client</h2>
                    <p class="text-sm text-slate-500">Livraison express, installation et support sont personnalisés selon
                        ces informations.</p>
                </div>

                <form action="{{ route('checkout.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="space-y-1">
                        <label for="customer_name" class="text-sm font-medium text-slate-700">Nom complet</label>
                        <input id="customer_name" name="customer_name" type="text"
                            value="{{ old('customer_name') }}" required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                        @error('customer_name')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="space-y-1">
                            <label for="customer_phone" class="text-sm font-medium text-slate-700">Téléphone</label>
                            <input id="customer_phone" name="customer_phone" type="text"
                                value="{{ old('customer_phone') }}" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            @error('customer_phone')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="space-y-1">
                            <label for="customer_address" class="text-sm font-medium text-slate-700">Zone de
                                livraison</label>
                            <input id="customer_address" name="customer_address" type="text"
                                value="{{ old('customer_address') }}" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            @error('customer_address')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="notes" class="text-sm font-medium text-slate-700">Instructions additionnelles
                            (optionnel)</label>
                        <textarea id="notes" name="notes" rows="4"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-2xl border border-blue-100 bg-blue-50 px-4 py-4 text-sm text-blue-900">
                        Nous générons un message WhatsApp regroupant vos produits, coordonnées et notes. Vous pouvez
                        l’ajuster avant envoi.
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Confirmer la commande
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
            </section>

            <aside class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900">Résumé du panier</h2>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                            {{ $items->count() }} articles
                        </span>
                    </div>
                    <div class="mt-4 space-y-4">
                        @foreach ($items as $item)
                            @php
                                $product = $item['product'];
                            @endphp
                            <div class="flex items-center gap-4 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                <img src="{{ $product->image ? asset('uploads/' . $product->image) : asset('uploads/image.png') }}"
                                    alt="{{ $product->name }}" class="h-16 w-16 rounded-xl object-cover">
                                <div class="flex-1 space-y-1">
                                    <p class="text-sm font-semibold text-slate-900">{{ $product->name }}</p>
                                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">
                                        {{ $product->category?->name }}</p>
                                    <p class="text-xs text-slate-500">Quantité : {{ $item['quantity'] }}</p>
                                </div>
                                <div class="text-sm font-semibold text-slate-900">
                                    {{ number_format($item['total'], 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6 space-y-3 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <div class="flex items-center justify-between text-sm text-slate-600">
                            <span>Sous-total</span>
                            <span>{{ number_format($grandTotal, 0, ',', ' ') }}
                                {{ config('shop.currency', 'FCFA') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm text-slate-600">
                            <span>Livraison (estimée)</span>
                            <span>Incluse Dakar</span>
                        </div>
                        <div class="flex items-center justify-between text-sm font-semibold text-slate-900">
                            <span>Total</span>
                            <span>{{ number_format($grandTotal, 0, ',', ' ') }}
                                {{ config('shop.currency', 'FCFA') }}</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-3 rounded-3xl border border-blue-100 bg-blue-50 p-6 text-sm text-blue-900 shadow-sm">
                    <h3 class="font-semibold">Comment ça marche ?</h3>
                    <ul class="mt-3 space-y-2 text-blue-800">
                        <li>1. Remplissez vos informations et confirmez.</li>
                        <li>2. Un message WhatsApp pré-rempli s’ouvre pour validation.</li>
                        <li>3. Nous planifions livraison, installation et support.</li>
                    </ul>
                    <p class="text-xs text-blue-700">
                        Formule Premium : intégration SSO (Google, Microsoft) et automatisations CRM disponibles sur devis.
                    </p>
                </div>
            </aside>
        </div>
    </div>
@endsection
