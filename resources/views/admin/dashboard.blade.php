@extends('layouts.admin')

@section('content')
    <div class="space-y-8">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @php
                $metrics = [
                    ['label' => 'Revenu (30j)', 'value' => '4 500 000 FCFA', 'delta' => '+12%', 'icon' => '💰'],
                    ['label' => 'Commandes', 'value' => '128', 'delta' => '+8%', 'icon' => '🛒'],
                    ['label' => 'Clients actifs', 'value' => '312', 'delta' => '+5%', 'icon' => '👥'],
                    ['label' => 'Ruptures stock', 'value' => '3 produits', 'delta' => 'À surveiller', 'icon' => '⚠️'],
                ];
            @endphp
            @foreach ($metrics as $metric)
                <article
                    class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <span class="text-2xl">{{ $metric['icon'] }}</span>
                        <span class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $metric['label'] }}</span>
                    </div>
                    <p class="mt-4 text-2xl font-semibold text-slate-900 dark:text-white">{{ $metric['value'] }}</p>
                    <p class="text-xs text-emerald-500">{{ $metric['delta'] }}</p>
                </article>
            @endforeach
        </div>

        <section class="grid gap-6 xl:grid-cols-[1.2fr,0.8fr]">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <header class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Performance ventes</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Derniers 6 mois</p>
                    </div>
                    <select
                        class="rounded-full border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                        <option>Revenus</option>
                        <option>Commandes</option>
                        <option>Panier moyen</option>
                    </select>
                </header>
                <div class="mt-6 h-64 rounded-2xl bg-slate-100 dark:bg-slate-800/60"></div>
            </div>

            <div class="space-y-6">
                <div
                    class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Actions rapides</h2>
                    <div class="mt-4 grid gap-3">
                        <a href="{{ route('admin.products.create') }}"
                            class="group flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300 dark:hover:border-blue-500/50 dark:hover:bg-blue-500/10 dark:hover:text-blue-300">
                            <span class="inline-flex items-center gap-2">
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300">
                                    +
                                </span>
                                Ajouter un produit
                            </span>
                            <span class="transition group-hover:translate-x-1">→</span>
                        </a>
                        <a href="{{ route('admin.promotions.create') }}"
                            class="group flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-600 dark:border-slate-700 dark:text-slate-300 dark:hover:border-violet-500/50 dark:hover:bg-violet-500/10 dark:hover:text-violet-300">
                            <span class="inline-flex items-center gap-2">
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-violet-500/10 text-violet-500 dark:bg-violet-500/10 dark:text-violet-300">
                                    %
                                </span>
                                Lancer une promotion
                            </span>
                            <span class="transition group-hover:translate-x-1">→</span>
                        </a>
                        <a href="{{ route('admin.orders.index') }}"
                            class="group flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-600 dark:border-slate-700 dark:text-slate-300 dark:hover:border-emerald-500/50 dark:hover:bg-emerald-500/10 dark:hover:text-emerald-300">
                            <span class="inline-flex items-center gap-2">
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500/10 text-emerald-500 dark:bg-emerald-500/10 dark:text-emerald-300">
                                    ⏳
                                </span>
                                Commandes en attente
                            </span>
                            <span class="transition group-hover:translate-x-1">→</span>
                        </a>
                    </div>
                </div>

                <div
                    class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Alertes stock à traiter</h2>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li
                            class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 dark:border-slate-800">
                            <span>HP Omen 16</span>
                            <span class="text-red-500">Stock : 2</span>
                        </li>
                        <li
                            class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 dark:border-slate-800">
                            <span>Monitor Dell 27"</span>
                            <span class="text-amber-500">Stock : 5</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header
                class="flex flex-col gap-2 border-b border-slate-200 px-6 py-4 text-sm dark:border-slate-800 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Dernières commandes</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Suivi des 10 dernières ventes</p>
                </div>
                <a href="{{ route('admin.orders.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Voir toutes les commandes
                </a>
            </header>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead
                        class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.3em] text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Commande</th>
                            <th class="px-6 py-4">Client</th>
                            <th class="px-6 py-4">Montant</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach (range(1, 6) as $order)
                            <tr class="text-slate-700 dark:text-slate-300">
                                <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">
                                    #CMD-2024{{ $order }}</td>
                                <td class="px-6 py-4">
                                    <div>Fatou Ndiaye</div>
                                    <p class="text-xs text-slate-400">+221 77 000 00 00</p>
                                </td>
                                <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-300">320 000 FCFA</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-300">Livrée</span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    {{ now()->subDays($order)->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700">
                                        👁️
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
