<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-200">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion admin – {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center px-4">
    <div
        class="grid w-full max-w-4xl items-center gap-10 rounded-4xl border border-slate-200 bg-white/80 p-10 shadow-xl backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 lg:grid-cols-[1.1fr,0.9fr]">
        <div class="space-y-8">
            <div class="space-y-3">
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-slate-400 dark:border-slate-700 dark:text-slate-500">
                    Back Office
                </div>
                <h1 class="text-3xl font-semibold text-slate-900 dark:text-white">
                    Bienvenue sur l’espace admin de {{ config('app.name') }}
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Connectez-vous pour gérer les produits, commandes et promotions. Une authentification renforcée
                    protège vos données.
                </p>
            </div>

            <ul class="space-y-3 text-sm text-slate-600 dark:text-slate-300">
                <li class="flex items-center gap-3">
                    <span
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300">1</span>
                    SSO et double authentification prêts à l’emploi
                </li>
                <li class="flex items-center gap-3">
                    <span
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300">2</span>
                    Gestion précise des rôles et permissions
                </li>
                <li class="flex items-center gap-3">
                    <span
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-600/10 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300">3</span>
                    Connexion rapide via email ou OTP WhatsApp
                </li>
            </ul>
        </div>

        <form action="{{ route('admin.login.attempt') }}" method="POST"
            class="space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-lg dark:border-slate-800 dark:bg-slate-900">
            @csrf

            <div class="space-y-2 text-center">
                <h2 class="text-xl font-semibold text-slate-900 dark:text-white">Connexion</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Utilisez vos identifiants ou demandez un code par WhatsApp.
                </p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Mot de passe</label>
                    <input type="password" name="password"
                        class="mt-2 w-full rounded-full border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                </div>
                <div class="flex items-center justify-between text-sm text-slate-500 dark:text-slate-400">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="remember">
                        <span>Se souvenir de moi</span>
                    </label>
                    <a href="{{ route('admin.password.request') }}"
                        class="text-blue-600 hover:underline dark:text-blue-300">
                        Mot de passe oublié ?
                    </a>
                </div>
            </div>

            <div class="space-y-3">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow hover:bg-blue-700">
                    Se connecter
                </button>
                <button type="button"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Recevoir un code par WhatsApp
                </button>
            </div>

            <div class="text-center text-xs text-slate-400 dark:text-slate-500">
                © {{ date('Y') }} {{ config('app.name') }}. Secure Admin Suite.
            </div>
        </form>
    </div>
</body>

</html>
