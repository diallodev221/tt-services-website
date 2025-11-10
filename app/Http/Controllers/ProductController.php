<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class ProductController extends Controller
{
    public function index(): View
    {
        $categories = $this->safeFetch(fn() => Category::orderBy('name')->withCount('products')->get());
        $products = $this->safeFetch(fn() => Product::with('category')
            ->latest()
            ->take(config('shop.items_per_page', 30))
            ->get());

        return view('products.index', [
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function show(Product $product): View
    {
        $product->load('category');

        return view('products.show', [
            'product' => $product,
        ]);
    }

    /**
     * @param callable $callback
     */
    private function safeFetch(callable $callback): Collection
    {
        try {
            $results = $callback();

            return $results instanceof Collection ? $results : collect($results);
        } catch (\Throwable $e) {
            return collect();
        }
    }
}
