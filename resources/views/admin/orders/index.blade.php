@extends('layouts.admin')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Commandes</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Suivez vos commandes, mettez à jour les statuts et contactez rapidement les clients.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="button"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Exporter (CSV)
                </button>
                <button type="button"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Télécharger factures
                </button>
            </div>
        </div>

        <form
            class="grid gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Recherche</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Référence, client, téléphone…"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Statut</label>
                    <select name="status"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <option value="">Tous</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Paiement</label>
                    <select name="payment"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <option value="">Tous</option>
                        @foreach ($paymentMethods as $method)
                            <option value="{{ $method }}" @selected(request('payment') === $method)>
                                {{ ucfirst($method) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Période</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                </div>
            </div>
            <div class="flex flex-wrap gap-3 text-xs">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Appliquer
                </button>
                <a href="{{ route('admin.orders.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-red-200 hover:text-red-600 dark:border-slate-700 dark:text-slate-300">
                    Réinitialiser
                </a>
            </div>
        </form>

        <div
            class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div
                class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                <span>{{ $orders->total() }} commandes trouvées</span>
                <div class="flex flex-wrap gap-2 text-xs">
                    <button class="product-tag hover:border-blue-200 hover:text-blue-600">Marquer comme expédiées</button>
                    <button class="product-tag hover:border-blue-200 hover:text-blue-600">Marquer comme livrées</button>
                    <button class="product-tag hover:border-red-200 hover:text-red-600">Annuler</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead
                        class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.3em] text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-4">
                                <input type="checkbox" class="rounded border-slate-300">
                            </th>
                            <th class="px-6 py-4">Commande</th>
                            <th class="px-6 py-4">Client</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Paiement</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($orders as $order)
                            <tr class="text-slate-700 dark:text-slate-300">
                                <td class="px-6 py-4">
                                    <input type="checkbox" class="rounded border-slate-300">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span
                                            class="font-semibold text-slate-900 dark:text-white">#{{ $order->reference ?? $order->id }}</span>
                                        <span class="text-xs text-slate-400">
                                            {{ $order->items_count ?? ($order->items->count() ?? 0) }} produits
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-slate-600 dark:text-slate-300">
                                        {{ $order->customer_name ?? ($order->customer->name ?? 'Client') }}
                                        <br>
                                        <span
                                            class="text-xs text-slate-400">{{ $order->customer_email ?? ($order->customer->email ?? '—') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-300">
                                    {{ number_format($order->total ?? 0, 0, ',', ' ') }}
                                    {{ config('shop.currency', 'FCFA') }}
                                </td>
                                <td class="px-6 py-4 text-xs uppercase tracking-[0.3em] text-slate-400">
                                    {{ $order->payment_method ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $badges = [
                                            'pending' => 'bg-amber-50 text-amber-600',
                                            'confirmed' => 'bg-blue-50 text-blue-600',
                                            'shipped' => 'bg-violet-50 text-violet-600',
                                            'delivered' => 'bg-emerald-50 text-emerald-600',
                                            'cancelled' => 'bg-red-50 text-red-600',
                                        ];
                                    @endphp
                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $badges[$order->status] ?? 'bg-slate-100 text-slate-500' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    {{ optional($order->created_at)->format('d M Y H:i') ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.orders.show', ['order' => $order->id ?? $loop->iteration]) }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700">
                                            👁️
                                        </a>
                                        <a href="https://wa.me/{{ $order->customer_phone ?? ($order->customer->phone ?? '') }}?text=Bonjour%20{{ urlencode($order->customer_name ?? ($order->customer->name ?? 'client')) }},%20concernant%20votre%20commande%20{{ $order->reference ?? $order->id }}"
                                            target="_blank" rel="noopener"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-emerald-200 hover:text-emerald-600 dark:border-slate-700">
                                            💬
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="px-6 py-16 text-center text-sm text-slate-500 dark:text-slate-400">
                                    Aucune commande ne correspond à ces filtres.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div
                class="flex flex-col gap-3 border-t border-slate-200 px-6 py-4 text-sm text-slate-500 dark:border-slate-800 md:flex-row md:items-center md:justify-between">
                <div>
                    Affichage {{ $orders->firstItem() }} - {{ $orders->lastItem() }} sur {{ $orders->total() }} commandes
                </div>
                <div>
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
