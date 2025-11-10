<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

class PromotionController extends Controller
{
    public function index(): View
    {
        return view('admin.promotions.index', [
            'promotions' => $this->resolvePromotions(),
        ]);
    }

    public function create(): View
    {
        $categories = $this->safeFetch(fn() => Category::orderBy('name')->get());
        $products = $this->safeFetch(fn() => Product::orderBy('name')->get());

        return view('admin.promotions.create', [
            'categories' => $categories->isNotEmpty() ? $categories : $this->sampleCategories(),
            'products' => $products->isNotEmpty() ? $products : $this->sampleProducts(),
            'promotion' => null,
        ]);
    }

    public function store(): RedirectResponse
    {
        return redirect()
            ->route('admin.promotions.index')
            ->with('status', 'Promotion créée (simulation).');
    }

    public function edit($promotion): View
    {
        $categories = $this->safeFetch(fn() => Category::orderBy('name')->get());
        $products = $this->safeFetch(fn() => Product::orderBy('name')->get());

        return view('admin.promotions.create', [
            'categories' => $categories->isNotEmpty() ? $categories : $this->sampleCategories(),
            'products' => $products->isNotEmpty() ? $products : $this->sampleProducts(),
            'promotion' => $this->samplePromotion((int) $promotion),
        ]);
    }

    public function update($promotion): RedirectResponse
    {
        return redirect()
            ->route('admin.promotions.edit', ['promotion' => $promotion])
            ->with('status', 'Promotion mise à jour (simulation).');
    }

    public function destroy($promotion): RedirectResponse
    {
        return redirect()
            ->route('admin.promotions.index')
            ->with('status', "Promotion #$promotion supprimée (simulation).");
    }

    private function resolvePromotions(): Collection
    {
        return collect(range(1, 3))->map(fn(int $i) => $this->samplePromotion($i));
    }

    private function samplePromotion(int $id): Fluent
    {
        return new Fluent([
            'id' => $id,
            'name' => "Campagne spéciale #$id",
            'description' => 'Campagne fictive pour illustrer le back-office.',
            'type' => 'percent',
            'value_type' => 'percent',
            'value' => 10 + $id,
            'code' => "DEMO$id",
            'starts_at' => now()->subDays($id),
            'ends_at' => now()->addDays(7 - $id),
            'usage_limit' => 100,
            'minimum_amount' => 50000,
            'categories' => $this->sampleCategories(),
            'products' => $this->sampleProducts(),
        ]);
    }

    private function sampleCategories(): Collection
    {
        return collect([
            new Fluent(['id' => 1, 'name' => 'Laptops']),
            new Fluent(['id' => 2, 'name' => 'Accessoires']),
            new Fluent(['id' => 3, 'name' => 'Gaming']),
        ]);
    }

    private function sampleProducts(): Collection
    {
        return collect([
            new Fluent(['id' => 1, 'name' => 'Laptop Pro 15"']),
            new Fluent(['id' => 2, 'name' => 'Clavier mécanique RGB']),
            new Fluent(['id' => 3, 'name' => 'Souris sans fil ultra légère']),
        ]);
    }

    /**
     * @param  callable  $callback
     */
    private function safeFetch(callable $callback): Collection
    {
        try {
            $result = $callback();

            return $result instanceof Collection ? $result : collect($result);
        } catch (\Throwable $e) {
            return collect();
        }
    }
}
