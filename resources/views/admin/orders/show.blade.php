@extends('layouts.admin')

@section('content')
    <div class="space-y-8">
        <nav class="flex flex-wrap items-center gap-3 text-sm text-slate-500">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
            <span>/</span>
            <a href="{{ route('admin.orders.index') }}" class="hover:text-blue-600">Commandes</a>
            <span>/</span>
            <span class="font-semibold text-slate-700 dark:text-slate-200">Commande
                #{{ $order->reference ?? $order->id }}</span>
        </nav>

        <div class="grid gap-6 lg:grid-cols-[1fr,0.38fr]">
            <div class="space-y-6">
                <section
                    class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="space-y-1">
                            <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Commande
                                #{{ $order->reference ?? $order->id }}</h1>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Passée le {{ optional($order->created_at)->format('d M Y à H:i') ?? '—' }}
                            </p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Payer via {{ $order->payment_method ?? '—' }}
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <form
                                action="{{ route('admin.orders.updateStatus', ['order' => $order->id ?? request('order')]) }}"
                                method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status"
                                    class="rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-slate-600 focus:border-blue-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow hover:bg-blue-700">
                                    Mettre à jour
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4">
                        <h2 class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400 dark:text-slate-500">
                            Historique statut</h2>
                        <ol class="space-y-3 text-sm text-slate-600 dark:text-slate-300">
                            @forelse ($order->status_history ?? [] as $history)
                                <li class="flex items-center gap-3">
                                    <span
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-sm font-semibold text-blue-600 dark:bg-blue-500/10 dark:text-blue-300">
                                        {{ ucfirst(substr($history->status, 0, 1)) }}
                                    </span>
                                    <div>
                                        <p class="font-semibold text-slate-900 dark:text-white">
                                            {{ ucfirst($history->status) }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            {{ optional($history->updated_at)->format('d M Y H:i') ?? '—' }} —
                                            {{ $history->user?->name ?? 'Système' }}
                                        </p>
                                    </div>
                                </li>
                            @empty
                                <li class="text-xs text-slate-400">Aucun historique disponible</li>
                            @endforelse
                        </ol>
                    </div>
                </section>

                <section
                    class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Produits
                            ({{ $order->items->count() }})</h2>
                        <span class="text-sm text-slate-500 dark:text-slate-400">Total :
                            {{ number_format($order->total, 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}</span>
                    </div>
                    <div class="space-y-4">
                        @foreach ($order->items ?? collect() as $item)
                            <article
                                class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 transition hover:border-blue-200 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900/60 dark:text-slate-300 sm:flex-row sm:items-center">
                                <div class="flex items-center gap-4 sm:w-2/3">
                                    <img src="{{ $item->product->image_url ?? asset('images/placeholder-product.jpg') }}"
                                        alt="" class="h-14 w-14 rounded-xl object-cover">
                                    <div>
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $item->product->name }}
                                        </p>
                                        <p class="text-xs text-slate-400">SKU: {{ $item->product->sku ?? '—' }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-1 items-center justify-between gap-3 sm:justify-end">
                                    <div class="text-xs">
                                        <p class="uppercase tracking-[0.3em] text-slate-400">Quantité</p>
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $item->quantity ?? 0 }}
                                        </p>
                                    </div>
                                    <div class="text-xs">
                                        <p class="uppercase tracking-[0.3em] text-slate-400">Sous-total</p>
                                        <p class="font-semibold text-blue-600 dark:text-blue-300">
                                            {{ number_format($item->total ?? 0, 0, ',', ' ') }}
                                            {{ config('shop.currency', 'FCFA') }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section
                    class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <header class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Notes internes</h2>
                    </header>
                    <div class="space-y-3">
                        @forelse ($order->internal_notes ?? [] as $note)
                            <div
                                class="rounded-2xl border border-slate-200 p-4 text-sm text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                <div class="flex items-center justify-between">
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $note->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $note->created_at->format('d M Y H:i') }}</p>
                                </div>
                                <p class="mt-2">{{ $note->content }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Aucune note interne.</p>
                        @endforelse
                        <form action="{{ route('admin.orders.notes.store', ['order' => $order->id ?? request('order')]) }}"
                            method="POST" class="space-y-3">
                            @csrf
                            <textarea name="note"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200"
                                rows="4" placeholder="Ajouter une note pour le staff…"></textarea>
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-700 dark:bg-blue-600 dark:hover:bg-blue-700">
                                Enregistrer la note
                            </button>
                        </form>
                    </div>
                </section>
            </div>

            <aside class="space-y-6">
                <section
                    class="space-y-3 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Client</h2>
                    <div class="space-y-2 text-sm text-slate-600 dark:text-slate-300">
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $order->customer->name ?? ($order->customer_name ?? 'Client') }}</p>
                        <p>{{ $order->customer->email ?? ($order->customer_email ?? '—') }}</p>
                        <p>{{ $order->customer->phone ?? ($order->customer_phone ?? '—') }}</p>
                        <p class="text-xs text-slate-400">
                            {{ $order->customer->address ?? ($order->shipping_address ?? '—') }}</p>
                    </div>
                    <div class="grid gap-2">
                        <a href="https://wa.me/{{ $order->customer->phone ?? ($order->customer_phone ?? '') }}?text=Bonjour%20{{ urlencode($order->customer->name ?? ($order->customer_name ?? 'client')) }},%20concernant%20votre%20commande%20{{ $order->reference ?? $order->id }}"
                            target="_blank" rel="noopener"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-600">
                            Contacter via WhatsApp
                        </a>
                        <a href="mailto:{{ $order->customer->email ?? ($order->customer_email ?? '') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                            Envoyer un email
                        </a>
                    </div>
                </section>

                <section
                    class="space-y-3 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Paiement</h2>
                    <div class="space-y-2 text-sm text-slate-600 dark:text-slate-300">
                        <p><span class="font-semibold">Total :</span> {{ number_format($order->total ?? 0, 0, ',', ' ') }}
                            {{ config('shop.currency', 'FCFA') }}</p>
                        <p><span class="font-semibold">Sous-total :</span>
                            {{ number_format($order->subtotal ?? 0, 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}
                        </p>
                        <p><span class="font-semibold">Remise :</span> -
                            {{ number_format($order->discount ?? 0, 0, ',', ' ') }} {{ config('shop.currency', 'FCFA') }}
                        </p>
                        <p><span class="font-semibold">Mode :</span> {{ $order->payment_method ?? '—' }}</p>
                        <p><span class="font-semibold">Référence paiement :</span> {{ $order->payment_reference ?? '—' }}
                        </p>
                    </div>
                    <div class="grid gap-2">
                        <a href="{{ route('admin.orders.invoice', ['order' => $order->id ?? request('order')]) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                            Exporter la facture PDF
                        </a>
                        <button type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                            Ré-envoyer le reçu
                        </button>
                    </div>
                </section>

                <section
                    class="space-y-3 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Livraison</h2>
                    <div class="space-y-2 text-sm text-slate-600 dark:text-slate-300">
                        <p><span class="font-semibold">Adresse :</span><br>{{ $order->shipping_address ?? '—' }}</p>
                        <p><span class="font-semibold">Méthode :</span> {{ $order->shipping_method ?? '—' }}</p>
                        <p><span class="font-semibold">Date prévue :</span>
                            {{ optional($order->delivery_date)->format('d M Y') ?? '—' }}</p>
                    </div>
                    <div class="grid gap-2">
                        <button type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                            Préparer l’expédition
                        </button>
                        <button type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-700 dark:bg-blue-600 dark:hover:bg-blue-700">
                            Confirmer la livraison
                        </button>
                    </div>
                </section>
            </aside>
        </div>
    </div>
@endsection
