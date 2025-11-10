<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class Cart
{
    private const CART_KEY = 'cart';

    public static function get(): Collection
    {
        return collect(Session::get(self::CART_KEY, []));
    }

    public static function put(Collection $cart): void
    {
        if ($cart->isEmpty()) {
            Session::forget(self::CART_KEY);
            Session::put('cart_count', 0);

            return;
        }

        Session::put(self::CART_KEY, $cart->toArray());
        Session::put('cart_count', $cart->sum());
    }

    public static function add(Product $product, int $quantity = 1): void
    {
        $cart = self::get();
        $cart[$product->id] = $cart->get($product->id, 0) + max($quantity, 1);

        self::put($cart);
    }

    public static function update(Product $product, int $quantity): void
    {
        $cart = self::get();

        if ($quantity <= 0) {
            $cart->forget($product->id);
        } else {
            $cart[$product->id] = $quantity;
        }

        self::put($cart);
    }

    public static function remove(Product $product): void
    {
        $cart = self::get();
        $cart->forget($product->id);

        self::put($cart);
    }

    public static function clear(): void
    {
        self::put(collect());
    }

    public static function items(): Collection
    {
        $cart = self::get();

        if ($cart->isEmpty()) {
            return collect();
        }

        $products = Product::whereIn('id', $cart->keys())
            ->get()
            ->keyBy('id');

        return $cart->map(function ($quantity, $productId) use ($products) {
            /** @var Product|null $product */
            $product = $products->get($productId);

            if (!$product) {
                return null;
            }

            $quantity = (int) $quantity;
            $total = $quantity * (float) $product->price;

            return [
                'product' => $product,
                'quantity' => $quantity,
                'total' => $total,
            ];
        })->filter();
    }

    public static function grandTotal(): float
    {
        return self::items()->sum('total');
    }
}
