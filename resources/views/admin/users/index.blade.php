@extends('layouts.admin')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Utilisateurs</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Gérez les rôles, accès et préférences de votre équipe.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="button"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-blue-700">
                    Inviter un membre
                </button>
            </div>
        </div>

        <form
            class="grid gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Recherche</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, email…"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Rôle</label>
                    <select name="role"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <option value="">Tous</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Statut</label>
                    <select name="status"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <option value="">Tous</option>
                        <option value="active" @selected(request('status') === 'active')>Actif</option>
                        <option value="invited" @selected(request('status') === 'invited')>Invité</option>
                        <option value="suspended" @selected(request('status') === 'suspended')>Suspendu</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Dernière
                        connexion</label>
                    <input type="date" name="last_login" value="{{ request('last_login') }}"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                </div>
            </div>
            <div class="flex flex-wrap gap-3 text-xs">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Appliquer
                </button>
                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-red-200 hover:text-red-600 dark:border-slate-700 dark:text-slate-300">
                    Réinitialiser
                </a>
            </div>
        </form>

        <div
            class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div
                class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                <span>{{ $users->total() }} membres</span>
                <div class="flex flex-wrap gap-2 text-xs">
                    <button class="product-tag hover:border-blue-200 hover:text-blue-600">Activer</button>
                    <button class="product-tag hover:border-blue-200 hover:text-blue-600">Suspendre</button>
                    <button class="product-tag hover:border-red-200 hover:text-red-600">Supprimer</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead
                        class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.3em] text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-4">
                                <input type="checkbox" class="rounded border-slate-300">
                            </th>
                            <th class="px-6 py-4">Utilisateur</th>
                            <th class="px-6 py-4">Rôle</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4">Dernière connexion</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($users as $user)
                            <tr class="text-slate-700 dark:text-slate-300">
                                <td class="px-6 py-4">
                                    <input type="checkbox" class="rounded border-slate-300">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-blue-600/10 text-sm font-semibold text-blue-600 dark:bg-blue-500/10 dark:text-blue-300">
                                            {{ strtoupper(Str::substr($user->name, 0, 2)) }}
                                        </span>
                                        <div>
                                            <p class="font-semibold text-slate-900 dark:text-white">{{ $user->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusStyles = [
                                            'active' => 'bg-emerald-50 text-emerald-600',
                                            'invited' => 'bg-blue-50 text-blue-600',
                                            'suspended' => 'bg-red-50 text-red-600',
                                        ];
                                    @endphp
                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$user->status] ?? 'bg-slate-100 text-slate-500' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    {{ $user->last_login_at?->diffForHumans() ?? 'Jamais' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', ['user' => $user->id ?? $loop->iteration]) }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700">
                                            ✏️
                                        </a>
                                        <button type="button"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 hover:border-red-200 hover:text-red-600 dark:border-slate-700">
                                            🗑️
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="px-6 py-16 text-center text-sm text-slate-500 dark:text-slate-400">
                                    Aucun utilisateur ne correspond à ces filtres.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div
                class="flex flex-col gap-3 border-t border-slate-200 px-6 py-4 text-sm text-slate-500 dark:border-slate-800 md:flex-row md:items-center md:justify-between">
                <div>
                    Affichage {{ $users->firstItem() }} - {{ $users->lastItem() }} sur {{ $users->total() }} utilisateurs
                </div>
                <div>
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
