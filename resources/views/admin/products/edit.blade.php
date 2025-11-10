@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('admin.products.index') }}" class="hover:text-blue-600">Produits</a>
                    <span>/</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $product->name }}</span>
                </nav>
                <h1 class="mt-2 text-2xl font-semibold text-slate-900 dark:text-white">Modifier le produit</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.products.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-blue-200 hover:text-blue-600 dark:border-slate-700 dark:text-slate-300">
                    Retour
                </a>
                <button form="product-form" type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Enregistrer
                </button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.15fr,0.85fr]">
            <form id="product-form" action="{{ route('admin.products.update', $product) }}" method="POST"
                enctype="multipart/form-data"
                class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow dark:border-slate-800 dark:bg-slate-900">
                @csrf
                @method('PUT')

                <section class="space-y-4">
                    <header class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Informations générales</h2>
                        <span class="text-xs uppercase tracking-[0.3em] text-slate-400">Obligatoire</span>
                    </header>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Nom</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Slug</label>
                            <input type="text" name="slug" value="{{ old('slug', $product->slug) }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Catégorie</label>
                            <select name="category_id"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                <option value="">Sélectionner</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Marque</label>
                            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Description</label>
                        <textarea name="description" rows="6"
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ old('description', $product->description) }}</textarea>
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
                        @foreach ($product->specifications ?? [] as $specKey => $specValue)
                            <div>
                                <label
                                    class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">{{ ucfirst(str_replace('-', ' ', $specKey)) }}</label>
                                <input type="text" name="specs[{{ $specKey }}]"
                                    value="{{ old("specs.$specKey", $specValue) }}"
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
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($product->media ?? [] as $media)
                            <div class="group relative rounded-2xl border border-slate-200 p-3 dark:border-slate-800">
                                <img src="{{ $media->getUrl() }}" alt=""
                                    class="h-36 w-full rounded-xl object-cover">
                                <button type="button"
                                    class="absolute right-2 top-2 inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/80 text-slate-500 shadow hover:text-red-500">
                                    ✕
                                </button>
                                <p class="mt-2 text-xs text-slate-400">{{ $media->name }}</p>
                            </div>
                        @endforeach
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
                            <input type="number" name="price" value="{{ old('price', $product->price) }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Prix
                                promo</label>
                            <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Stock</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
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
                                Produit publié
                                <p class="text-xs text-slate-400">Visible dans la boutique.</p>
                            </span>
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $product->is_published))>
                        </label>
                        <div class="text-xs text-slate-400">
                            Dernière mise à jour : <span
                                class="text-slate-500">{{ $product->updated_at?->diffForHumans() ?? '—' }}</span>
                        </div>
                    </div>
                </section>

                <section class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">SEO</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Meta
                                title</label>
                            <input type="text" name="seo[title]" value="{{ old('seo.title', $product->seo_title) }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Meta
                                description</label>
                            <textarea name="seo[description]" rows="3"
                                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ old('seo.description', $product->seo_description) }}</textarea>
                        </div>
                    </div>
                </section>

                <section class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Danger zone</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Supprimer ce produit le retirera définitivement du catalogue.
                    </p>
                    <button type="button"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600">
                        Supprimer le produit
                    </button>
                </section>
            </aside>
        </div>
    </div>
@endsection
