@php
    use Illuminate\Support\Facades\Vite;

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
<html lang="fr" class="h-full scroll-smooth bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-200">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} – Admin</title>
    @if ($shouldLoadAssets)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    @stack('head')
</head>

<body x-data="{ mobileMenuOpen: false }" :class="{ 'overflow-hidden': mobileMenuOpen }" class="min-h-screen">
    @include('admin.partials.sidebar')

    <div class="min-h-screen md:ml-64">
        <header
            class="sticky top-0 z-40 flex items-center justify-between border-b border-slate-200 bg-white/90 px-4 py-3 backdrop-blur dark:border-slate-800 dark:bg-slate-950/80 md:px-6">
            <div class="flex items-center gap-3">
                <button
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 text-slate-600 dark:border-slate-700 dark:text-slate-300 md:hidden"
                    @click="mobileMenuOpen = true">
                    ☰
                </button>
                <div class="hidden text-sm text-slate-400 md:block">
                    Back-Office {{ config('app.name') }}
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden md:block">
                    <input type="search" placeholder="Recherche globale…"
                        class="w-64 rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-600 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                </div>
                <button
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 text-slate-600 dark:border-slate-700 dark:text-slate-300">
                    🔔
                </button>
                <div
                    class="flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1 text-sm font-semibold text-slate-600 dark:border-slate-700 dark:text-slate-200">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-white">
                        {{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 1)) }}
                    </span>
                    <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                </div>
            </div>
        </header>

        <!-- Overlay mobile -->
        <div x-cloak x-show="mobileMenuOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/60 md:hidden"
            style="display: none;" @click="mobileMenuOpen = false"></div>

        <!-- Drawer mobile -->
        <aside x-cloak x-show="mobileMenuOpen" x-transition:enter="transition duration-200 transform"
            x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition duration-200 transform" x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 z-50 flex h-full w-72 flex-col gap-6 overflow-y-auto border-r border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950 md:hidden">
            @include('admin.partials.sidebar-content')
        </aside>

        <main class="px-4 py-8 md:px-6">
            @yield('content')
        </main>
    </div>

    <x-admin.toast-stack />
    @stack('scripts')
</body>

</html>
