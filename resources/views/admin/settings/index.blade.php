@extends('layouts.admin')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Paramètres système</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Configurez les informations de la boutique, WhatsApp, paiement, SEO et notifications.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button form="settings-form" type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-blue-700">
                    Enregistrer
                </button>
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Annuler
                </a>
            </div>
        </div>

        <form id="settings-form" action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data"
            class="grid gap-6 lg:grid-cols-2">
            @csrf
            @method('PUT')

            <section
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Boutique</h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Nom</label>
                        <input type="text" name="shop[name]"
                            value="{{ old('shop.name', $settings['shop']['name'] ?? '') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Description</label>
                        <textarea name="shop[description]" rows="3"
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ old('shop.description', $settings['shop']['description'] ?? '') }}</textarea>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Email</label>
                            <input type="email" name="shop[email]"
                                value="{{ old('shop.email', $settings['shop']['email'] ?? '') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Téléphone</label>
                            <input type="text" name="shop[phone]"
                                value="{{ old('shop.phone', $settings['shop']['phone'] ?? '') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Logo</label>
                        <input type="file" name="shop[logo]"
                            class="mt-2 w-full rounded-xl border border-dashed border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                </div>
            </section>

            <section
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">WhatsApp</h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Numéro</label>
                        <input type="text" name="whatsapp[number]"
                            value="{{ old('whatsapp.number', $settings['whatsapp']['number'] ?? '') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Message par
                            défaut</label>
                        <textarea name="whatsapp[default_message]" rows="3"
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ old('whatsapp.default_message', $settings['whatsapp']['default_message'] ?? '') }}</textarea>
                    </div>
                    <label
                        class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                        <span>
                            Bouton flottant actif
                            <p class="text-xs text-slate-400">Affiche un CTA WhatsApp sur toutes les pages.</p>
                        </span>
                        <input type="checkbox" name="whatsapp[floating]" value="1" @checked(old('whatsapp.floating', $settings['whatsapp']['floating'] ?? false))>
                    </label>
                </div>
            </section>

            <section
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Paiement & Taxes</h2>
                <div class="space-y-3">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Devise</label>
                            <input type="text" name="payments[currency]"
                                value="{{ old('payments.currency', $settings['payments']['currency'] ?? 'FCFA') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">TVA (%)</label>
                            <input type="number" step="0.1" name="payments[tax_rate]"
                                value="{{ old('payments.tax_rate', $settings['payments']['tax_rate'] ?? 0) }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Modes de paiement actifs</p>
                        @foreach (['cash', 'mobile_money', 'bank_transfer', 'card'] as $method)
                            <label
                                class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-600 dark:border-slate-800 dark:bg-slate-900/60 dark:text-slate-300">
                                <span>{{ Str::headline($method) }}</span>
                                <input type="checkbox" name="payments[modes][]" value="{{ $method }}"
                                    @checked(collect(old('payments.modes', $settings['payments']['modes'] ?? []))->contains($method))>
                            </label>
                        @endforeach
                    </div>
                </div>
            </section>

            <section
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">SEO & Métadonnées</h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Meta title</label>
                        <input type="text" name="seo[meta_title]"
                            value="{{ old('seo.meta_title', $settings['seo']['meta_title'] ?? '') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Meta
                            description</label>
                        <textarea name="seo[meta_description]" rows="3"
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ old('seo.meta_description', $settings['seo']['meta_description'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Image Open
                            Graph</label>
                        <input type="file" name="seo[og_image]"
                            class="mt-2 w-full rounded-xl border border-dashed border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                </div>
            </section>

            <section
                class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Notifications</h2>
                <div class="space-y-3 text-sm text-slate-600 dark:text-slate-300">
                    @foreach ([
            'order_confirmed' => 'Email de confirmation commande',
            'order_delivered' => 'Confirmation livraison',
            'weekly_report' => 'Rapport hebdo par email',
            'low_stock' => 'Alerte stock bas',
        ] as $key => $label)
                        <label
                            class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-900/60">
                            <span>
                                {{ $label }}
                                <p class="text-xs text-slate-400">
                                    @switch($key)
                                        @case('order_confirmed')
                                            Envoie un email au client dès qu’une commande est confirmée.
                                        @break

                                        @case('order_delivered')
                                            Notifie le client lors de la livraison.
                                        @break

                                        @case('weekly_report')
                                            Rapport des ventes envoyé chaque lundi matin.
                                        @break

                                        @case('low_stock')
                                            Alerte l’équipe quand un stock passe sous le seuil.
                                        @break
                                    @endswitch
                                </p>
                            </span>
                            <input type="checkbox" name="notifications[{{ $key }}]"
                                @checked(old("notifications.$key", $settings['notifications'][$key] ?? false))>
                        </label>
                    @endforeach
                </div>
            </section>
        </form>
    </div>
@endsection
