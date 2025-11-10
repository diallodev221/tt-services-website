<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(): View
    {
        $items = Cart::items();
        $grandTotal = Cart::grandTotal();

        return view('cart.index', [
            'items' => $items,
            'grandTotal' => $grandTotal,
        ]);
    }

    public function store(Product $product): RedirectResponse
    {
        Cart::add($product);

        return redirect()->back()->with('status', "{$product->name} a été ajouté au panier.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        Cart::update($product, $validated['quantity']);

        return redirect()->route('cart.index')->with('status', "{$product->name} a été mis à jour.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        Cart::remove($product);

        return redirect()->route('cart.index')->with('status', "{$product->name} a été retiré du panier.");
    }

    public function clear(): RedirectResponse
    {
        Cart::clear();

        return redirect()->route('cart.index')->with('status', 'Le panier a été vidé.');
    }
}
