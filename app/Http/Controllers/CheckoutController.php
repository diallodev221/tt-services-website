<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $items = Cart::items();

        if ($items->isEmpty()) {
            return redirect()
                ->route('products.index')
                ->with('status', 'Votre panier est vide.');
        }

        return view('checkout.create', [
            'items' => $items,
            'grandTotal' => Cart::grandTotal(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $items = Cart::items();

        if ($items->isEmpty()) {
            return redirect()
                ->route('products.index')
                ->with('status', 'Votre panier est vide.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $currency = config('shop.currency', 'FCFA');
        $orderLines = $items->map(function (array $item) use ($currency) {
            $product = $item['product'];
            $quantity = $item['quantity'];
            $total = number_format($item['total'], 0, ',', ' ');

            return "{$product->name} x{$quantity} ({$total} {$currency})";
        });

        $orderDetails = $orderLines->implode("\n");

        if (!empty($validated['notes'])) {
            $orderDetails .= "\nNotes: " . $validated['notes'];
        }

        $grandTotal = Cart::grandTotal();

        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'order_details' => $orderDetails,
        ]);

        $whatsappNumber = config('shop.whatsapp_number');

        $notes = $validated['notes'] ?? null;

        if (empty($whatsappNumber)) {
            Cart::clear();

            return redirect()
                ->route('products.index')
                ->with('status', 'Commande enregistrée mais le numéro WhatsApp n’est pas configuré.');
        }

        $message = $this->buildWhatsAppMessage($order, $orderLines, $grandTotal, $currency, $notes);
        $url = sprintf('https://wa.me/%s?text=%s', $whatsappNumber, $message);

        Cart::clear();

        return redirect()->away($url);
    }

    private function buildWhatsAppMessage(Order $order, Collection $orderLines, float $grandTotal, string $currency, ?string $notes = null): string
    {
        $lines = collect([
            'Nouvelle commande reçue !',
            'Nom: ' . $order->customer_name,
            'Téléphone: ' . $order->customer_phone,
            'Adresse: ' . $order->customer_address,
            '--- Produits ---',
        ])
            ->merge($orderLines)
            ->merge([
                'Total: ' . number_format($grandTotal, 0, ',', ' ') . " {$currency}",
            ]);

        if (!empty($notes)) {
            $lines->push('Notes: ' . $notes);
        }

        return urlencode(Str::of($lines->implode("\n"))->trim());
    }
}
