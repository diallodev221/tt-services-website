@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('admin.products.index') }}" class="hover:text-blue-600">Produits</a>
                    <span>/</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">Nouveau produit</span>
                </nav>
                <h1 class="mt-2 text-2xl font-semibold text-slate-900 dark:text-white">Ajouter un produit</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.products.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Annuler
                </a>
                <button form="product-form" type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Enregistrer
                </button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.15fr,0.85fr]">
            <form id="product-form" action="{{ route('admin.products.store') }}" method="POST"
                enctype="multipart/form-data"
                class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow dark:border-slate-800 dark:bg-slate-900">
                @csrf

                <section class="space-y-4">
                    <header class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Informations générales</h2>
                        <span class="text-xs uppercase tracking-[0.3em] text-slate-400">Obligatoire</span>
                    </header>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Nom</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Slug</label>
                            <input type="text" name="slug" value="{{ old('slug') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Catégorie</label>
                            <select name="category_id"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                <option value="">Sélectionner</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Marque</label>
                            <input type="text" name="brand" value="{{ old('brand') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Description</label>
                        <textarea name="description" rows="6"
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ old('description') }}</textarea>
                    </div>
                </section>

                <section class="space-y-4">
                    <header class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Spécifications techniques</h2>
                        <button type="button" class="text-xs font-semibold uppercase tracking-[0.3em] text-blue-600">
                            Ajouter une ligne
                        </button>
                    </header>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach (['Processeur', 'Ram', 'Stockage', 'GPU', 'Écran', 'Batterie'] as $spec)
                            <div>
                                <label
                                    class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">{{ $spec }}</label>
                                <input type="text" name="specs[{{ Str::slug($spec) }}]"
                                    value="{{ old('specs.' . Str::slug($spec)) }}"
                                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="space-y-4">
                    <header class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Images</h2>
                        <span class="text-xs text-slate-400">Max 10 images</span>
                    </header>
                    <div
                        class="flex flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-slate-300 p-6 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        <input type="file" name="images[]" multiple class="hidden" id="product-images">
                        <label for="product-images"
                            class="flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 px-4 py-2 font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                            Téléverser
                        </label>
                        <p>Glisser-déposer vos images ici ou cliquez pour parcourir.</p>
                    </div>
                </section>
            </form>

            <aside
                class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <section class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Prix & Stock</h2>
                    <div class="grid gap-4">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Prix</label>
                            <input type="number" name="price" value="{{ old('price') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Prix
                                promo</label>
                            <input type="number" name="sale_price" value="{{ old('sale_price') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Stock</label>
                            <input type="number" name="stock" value="{{ old('stock', 0) }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                    </div>
                </section>

                <section class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Publication</h2>
                    <div class="space-y-3">
                        <label
                            class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                            <span>
                                Publier le produit
                                <p class="text-xs text-slate-400">Le produit sera visible dans la boutique.</p>
                            </span>
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published'))>
                        </label>
                        <div class="text-xs text-slate-400">
                            Dernière sauvegarde : <span class="text-slate-500">—</span>
                        </div>
                    </div>
                </section>

                <section class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">SEO</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Meta
                                title</label>
                            <input type="text" name="seo[title]" value="{{ old('seo.title') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Meta
                                description</label>
                            <textarea name="seo[description]" rows="3"
                                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ old('seo.description') }}</textarea>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>
@endsection
