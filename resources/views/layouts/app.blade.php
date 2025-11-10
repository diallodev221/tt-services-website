@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Vite;

    $cartCount = session('cart_count', 0);
    $wishlistCount = session('wishlist_count', 0);
    $currency = config('shop.currency', 'FCFA');

    $hasBuiltAssets = file_exists(public_path('build/manifest.json'));
    $shouldLoadAssets = false;

    if (!app()->environment('testing')) {
        try {
            $shouldLoadAssets = $hasBuiltAssets || Vite::isRunningHot();
        } catch (\Throwable $e) {
            $shouldLoadAssets = false;
        }
    }
@endphp

<!DOCTYPE html>
<html lang="fr" class="h-full scroll-smooth bg-slate-50 text-slate-900">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link
        href="https://fonts.bunny.net/css?family=inter:400,500,600,700|poppins:600,700|sf-pro-text:400,500,600&display=swap"
        rel="stylesheet" />
    @if ($shouldLoadAssets)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body
    class="min-h-screen bg-slate-50 text-slate-900 antialiased transition-colors duration-300 dark:bg-slate-950 dark:text-slate-200">
    <header
        class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-slate-950/80">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 md:flex-nowrap">
            <a href="{{ route('products.index') }}" class="flex items-center gap-3">
                <span
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-slate-900 text-base font-bold text-white shadow-lg">
                    {{ Str::of(config('app.name'))->substr(0, 2)->upper() }}
                </span>
                <div>
                    <span class="block text-sm font-semibold tracking-tight text-slate-900 dark:text-white">
                        {{ config('app.name') }}
                    </span>
                    <span class="block text-[10px] uppercase tracking-[0.35em] text-slate-400 dark:text-slate-500">
                        Boutique Tech
                    </span>
                </div>
            </a>

            <div class="hidden items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300 md:flex">
                <a href="{{ route('products.index') }}#promotions"
                    class="hidden items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] font-semibold text-amber-600 shadow-sm transition hover:border-amber-300 hover:text-amber-700 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200 md:inline-flex">
                    🔥 Promotions
                </a>
                <a href="{{ route('products.index') }}#categories"
                    class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-[11px] font-semibold text-slate-600 shadow-sm transition hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 md:inline-flex">
                    🎯 Catégories
                </a>
                <a href="{{ route('products.index') }}#support"
                    class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-[11px] font-semibold text-slate-600 shadow-sm transition hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 md:inline-flex">
                    🤝 Support
                </a>

            </div>
            <div class="flex w-full items-center justify-between gap-2 md:w-auto md:justify-end">
                <button type="button" data-theme-toggle
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-blue-500 dark:hover:text-blue-400"
                    aria-label="Changer de thème">
                    <span data-theme-toggle-icon>🌙</span>
                </button>
                <a href="{{ route('cart.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                    🛒 Panier ({{ $cartCount }})
                </a>
                <a href="https://wa.me/{{ config('shop.whatsapp_number') }}?text=Je%20souhaite%20commander%20depuis%20la%20boutique"
                    target="_blank" rel="noopener"
                    class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-600">
                    WhatsApp
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-10" id="boutique">
        @if (session('status'))
            <div
                class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm dark:border-emerald-500/50 dark:bg-emerald-500/10 dark:text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-950">
        <div
            class="mx-auto flex max-w-7xl flex-col items-center gap-2 px-4 py-6 text-center text-sm text-slate-500 dark:text-slate-400 md:flex-row md:justify-between">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</span>
            <span>Monnaie: {{ $currency }}</span>
        </div>
    </footer>

    <button type="button" data-floating-whatsapp
        class="group fixed bottom-24 right-4 z-40 inline-flex items-center gap-3 rounded-full bg-emerald-500 px-4 py-3 text-sm font-semibold text-white shadow-2xl transition hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-300 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900">
        <span
            class="flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-lg font-semibold text-white">💬</span>
        <span class="pr-1">Support WhatsApp</span>
    </button>

    <nav
        class="fixed bottom-0 left-0 right-0 z-40 flex items-center justify-around border-t border-slate-200 bg-white/95 pb-safe pt-3 text-xs font-semibold text-slate-500 shadow-2xl backdrop-blur dark:border-slate-800 dark:bg-slate-950/90 md:hidden">
        <a href="{{ route('products.index') }}"
            class="flex flex-col items-center gap-1 hover:text-blue-600 @if (request()->routeIs('products.index')) text-blue-600 @endif">
            <span>🏠</span>
            Accueil
        </a>
        <a href="{{ route('products.index') }}#shop" class="flex flex-col items-center gap-1 hover:text-blue-600">
            <span>🛍️</span>
            Boutique
        </a>
        <a href="{{ route('products.index') }}#promotions"
            class="flex flex-col items-center gap-1 hover:text-blue-600">
            <span>🔥</span>
            Promotions
        </a>
        <a href="{{ route('products.index') }}#support" class="flex flex-col items-center gap-1 hover:text-blue-600">
            <span>🤝</span>
            Support
        </a>
        <a href="{{ route('cart.index') }}" class="flex flex-col items-center gap-1 hover:text-blue-600">
            <span>🛒</span>
            Panier
        </a>
        <a href="https://wa.me/{{ config('shop.whatsapp_number') }}?text=Je%20souhaite%20passer%20commande"
            target="_blank" rel="noopener" class="flex flex-col items-center gap-1 hover:text-blue-600">
            <span>💬</span>
            WhatsApp
        </a>
    </nav>

    <div id="quick-view-modal"
        class="pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 opacity-0 transition">
        <div
            class="relative w-full max-w-xl overflow-hidden rounded-3xl bg-white shadow-2xl transition dark:bg-slate-900">
            <button type="button" data-quick-view-close
                class="absolute right-5 top-5 inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 shadow hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300">
                ✕
            </button>
            <div class="grid gap-6 p-8 md:grid-cols-[1.1fr,0.9fr]">
                <div>
                    <img data-quick-view-image src="" alt=""
                        class="h-64 w-full rounded-2xl object-cover shadow-sm">
                </div>
                <div class="space-y-3">
                    <p data-quick-view-category class="text-xs uppercase tracking-[0.3em] text-slate-400"></p>
                    <h3 data-quick-view-title class="text-lg font-semibold text-slate-900 dark:text-white"></h3>
                    <p data-quick-view-description class="text-sm text-slate-600 dark:text-slate-300"></p>
                    <p data-quick-view-price class="text-xl font-semibold text-blue-600"></p>
                    <div class="flex flex-wrap gap-2 pt-2">
                        <a data-quick-view-link href="#"
                            class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                            Voir la fiche
                        </a>
                        <a data-quick-view-whatsapp href="#"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-600">
                            Commander via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.appConfig = {
            whatsappNumber: @json(config('shop.whatsapp_number')),
        };
    </script>
    <script>
        window.countdownConfig = {
            target: '{{ now()->addDays(3)->format('Y-m-d\TH:i:s') }}',
        };
    </script>
</body>

</html>
