<div class="flex h-full flex-col gap-6 text-sm text-slate-600 dark:text-slate-300">
    <div class="flex items-center gap-3">
        <span
            class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-base font-bold text-white">
            {{ strtoupper(substr(config('app.name'), 0, 2)) }}
        </span>
        <div>
            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ config('app.name') }}</p>
            <p class="text-xs text-slate-400 dark:text-slate-500">Admin Back Office</p>
        </div>
    </div>

    <nav class="flex-1 space-y-2">
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 rounded-full px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300' : 'hover:bg-blue-600/10 hover:text-blue-600 dark:hover:bg-blue-500/10 dark:hover:text-blue-300' }}">
            🏠 Dashboard
        </a>
        <a href="{{ route('admin.products.index') }}"
            class="flex items-center gap-3 rounded-full px-4 py-2 text-sm font-semibold {{ request()->is('admin/products*') ? 'bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300' : 'hover:bg-blue-600/10 hover:text-blue-600 dark:hover:bg-blue-500/10 dark:hover:text-blue-300' }}">
            💻 Produits
        </a>
        <a href="{{ route('admin.categories.index') }}"
            class="flex items-center gap-3 rounded-full px-4 py-2 text-sm font-semibold {{ request()->is('admin/categories*') ? 'bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300' : 'hover:bg-blue-600/10 hover:text-blue-600 dark:hover:bg-blue-500/10 dark:hover:text-blue-300' }}">
            🗂️ Catégories
        </a>
        <a href="{{ route('admin.orders.index') }}"
            class="flex items-center gap-3 rounded-full px-4 py-2 text-sm font-semibold {{ request()->is('admin/orders*') ? 'bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300' : 'hover:bg-blue-600/10 hover:text-blue-600 dark:hover:bg-blue-500/10 dark:hover:text-blue-300' }}">
            📦 Commandes
        </a>
        <a href="{{ route('admin.promotions.index') }}"
            class="flex items-center gap-3 rounded-full px-4 py-2 text-sm font-semibold {{ request()->is('admin/promotions*') ? 'bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300' : 'hover:bg-blue-600/10 hover:text-blue-600 dark:hover:bg-blue-500/10 dark:hover:text-blue-300' }}">
            🎯 Promotions
        </a>
        <a href="{{ route('admin.users.index') }}"
            class="flex items-center gap-3 rounded-full px-4 py-2 text-sm font-semibold {{ request()->is('admin/users*') ? 'bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300' : 'hover:bg-blue-600/10 hover:text-blue-600 dark:hover:bg-blue-500/10 dark:hover:text-blue-300' }}">
            👤 Utilisateurs
        </a>
        <a href="{{ route('admin.settings.index') }}"
            class="flex items-center gap-3 rounded-full px-4 py-2 text-sm font-semibold {{ request()->is('admin/settings*') ? 'bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300' : 'hover:bg-blue-600/10 hover:text-blue-600 dark:hover:bg-blue-500/10 dark:hover:text-blue-300' }}">
            ⚙️ Paramètres
        </a>
    </nav>

    <div class="space-y-3 text-sm">
        <a href="{{ route('admin.products.create') }}"
            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-4 py-2 font-semibold text-white shadow hover:bg-blue-700">
            + Ajouter un produit
        </a>
        <a href="{{ route('admin.promotions.create') }}"
            class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-2 font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
            + Nouvelle promo
        </a>
        <form action="{{ route('logout') }}" method="POST" class="pt-2">
            @csrf
            <button type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600">
                Se déconnecter
            </button>
        </form>
        <p class="text-center text-xs text-slate-400 dark:text-slate-600">v1.0 – Back Office</p>
    </div>
</div>
