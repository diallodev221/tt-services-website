@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('admin.users.index') }}" class="hover:text-blue-600">Utilisateurs</a>
                    <span>/</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $user->name }}</span>
                </nav>
                <h1 class="mt-2 text-2xl font-semibold text-slate-900 dark:text-white">Profil utilisateur</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Retour
                </a>
                <button form="user-form" type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Enregistrer
                </button>
            </div>
        </div>

        <form id="user-form" action="{{ route('admin.users.update', ['user' => $user->id ?? request('user')]) }}"
            method="POST" class="grid gap-6 lg:grid-cols-[1.1fr,0.9fr]">
            @csrf
            @method('PUT')

            <section
                class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow dark:border-slate-800 dark:bg-slate-900">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Nom</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Téléphone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Rôle</label>
                        <select name="role"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                            @foreach ($roles as $role)
                                <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucfirst($role) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Adresse</label>
                    <textarea name="address" rows="3"
                        class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ old('address', $user->address) }}</textarea>
                </div>

                <div
                    class="space-y-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-slate-800 dark:bg-slate-900/60 dark:text-slate-300">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Connexion</p>
                    <div class="grid gap-2 md:grid-cols-2">
                        <div>
                            <span class="text-xs text-slate-400">Dernière connexion</span>
                            <p class="font-semibold text-slate-900 dark:text-white">
                                {{ $user->last_login_at?->diffForHumans() ?? 'Jamais' }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400">MFA</span>
                            <p class="font-semibold text-slate-900 dark:text-white">
                                {{ $user->mfa_enabled ? 'Activée' : 'Non activée' }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <aside
                class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <section class="space-y-3">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Permissions</h2>
                    <label
                        class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                        <span>
                            Gestion catalogue
                            <p class="text-xs text-slate-400">Accès complet aux produits & catégories.</p>
                        </span>
                        <input type="checkbox" name="permissions[catalog]" value="1" @checked(old('permissions.catalog', $user->can('manage_catalog')))>
                    </label>
                    <label
                        class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                        <span>
                            Gestion commandes
                            <p class="text-xs text-slate-400">Mettre à jour les statuts, rembourser, télécharger factures.
                            </p>
                        </span>
                        <input type="checkbox" name="permissions[orders]" value="1" @checked(old('permissions.orders', $user->can('manage_orders')))>
                    </label>
                    <label
                        class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                        <span>
                            Administration
                            <p class="text-xs text-slate-400">Accès aux paramètres et à la gestion des membres.</p>
                        </span>
                        <input type="checkbox" name="permissions[admin]" value="1" @checked(old('permissions.admin', $user->can('manage_settings')))>
                    </label>
                </section>

                <section class="space-y-3">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Sécurité</h2>
                    <button type="button"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                        Réinitialiser le mot de passe
                    </button>
                    <button type="button"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-emerald-200 hover:text-emerald-600 dark:border-slate-700 dark:text-slate-300">
                        Forcer l’activation MFA
                    </button>
                </section>

                <section class="space-y-3">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Danger zone</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Suspendre ou supprimer un compte révoque immédiatement son accès.
                    </p>
                    <button type="button"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-amber-200 hover:text-amber-600 dark:border-slate-700 dark:text-slate-300">
                        Suspendre
                    </button>
                    <button type="button"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600">
                        Supprimer l’utilisateur
                    </button>
                </section>
            </aside>
        </form>
    </div>
@endsection
