<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => $this->resolveOrders(),
            'statuses' => collect(['pending', 'confirmed', 'shipped', 'delivered', 'cancelled']),
            'paymentMethods' => collect(['cash', 'mobile money', 'bank transfer']),
        ]);
    }

    public function show($order): View
    {
        return view('admin.orders.show', [
            'order' => $this->resolveOrder((int) $order),
            'statuses' => collect(['pending', 'confirmed', 'shipped', 'delivered', 'cancelled']),
        ]);
    }

    public function updateStatus($order): RedirectResponse
    {
        return redirect()
            ->route('admin.orders.show', ['order' => $order])
            ->with('status', "Statut de la commande #$order mis à jour (simulation).");
    }

    public function storeNote($order): RedirectResponse
    {
        return redirect()
            ->route('admin.orders.show', ['order' => $order])
            ->with('status', "Note ajoutée à la commande #$order (simulation).");
    }

    public function invoice($order): RedirectResponse
    {
        return redirect()
            ->route('admin.orders.show', ['order' => $order])
            ->with('status', "Génération de la facture pour la commande #$order (simulation).");
    }

    private function resolveOrders(): LengthAwarePaginator
    {
        try {
            return Order::query()->latest()->paginate(10);
        } catch (\Throwable $e) {
            $items = $this->sampleOrders();

            return new LengthAwarePaginator(
                $items,
                $items->count(),
                10,
                1,
                ['path' => request()->url()]
            );
        }
    }

    private function resolveOrder(int $order): Fluent
    {
        try {
            $model = Order::query()->findOrFail($order);

            return new Fluent([
                'id' => $model->id,
                'reference' => $model->id,
                'total' => $model->total ?? 0,
                'subtotal' => $model->subtotal ?? 0,
                'discount' => $model->discount ?? 0,
                'payment_method' => $model->payment_method ?? 'cash',
                'status' => $model->status ?? 'pending',
                'created_at' => $model->created_at ?? now(),
                'items' => collect(),
                'items_count' => 0,
                'customer' => new Fluent([
                    'name' => $model->customer_name ?? 'Client',
                    'email' => $model->customer_email ?? 'client@example.com',
                    'phone' => $model->customer_phone ?? '+221770000000',
                    'address' => $model->customer_address ?? 'Dakar, Sénégal',
                ]),
                'status_history' => collect(),
                'internal_notes' => collect(),
                'shipping_address' => $model->shipping_address ?? 'Dakar, Sénégal',
                'shipping_method' => $model->shipping_method ?? 'Retrait boutique',
                'delivery_date' => $model->delivery_date ?? now()->addDays(2),
            ]);
        } catch (\Throwable $e) {
            return $this->sampleOrder($order);
        }
    }

    private function sampleOrders(): Collection
    {
        return collect(range(1, 6))->map(fn(int $id) => $this->sampleOrder($id));
    }

    private function sampleOrder(int $id): Fluent
    {
        $items = collect([
            new Fluent([
                'quantity' => 1,
                'total' => 280000,
                'product' => new Fluent([
                    'name' => 'Laptop Pro ' . $id,
                    'sku' => 'LP-' . $id,
                    'image_url' => 'https://via.placeholder.com/120x120.png?text=Laptop',
                ]),
            ]),
            new Fluent([
                'quantity' => 2,
                'total' => 80000,
                'product' => new Fluent([
                    'name' => 'Casque Gaming',
                    'sku' => 'HD-' . $id,
                    'image_url' => 'https://via.placeholder.com/120x120.png?text=Casque',
                ]),
            ]),
        ]);

        return new Fluent([
            'id' => $id,
            'reference' => 'CMD-2024' . str_pad((string) $id, 3, '0', STR_PAD_LEFT),
            'items' => $items,
            'items_count' => $items->sum('quantity'),
            'total' => $items->sum('total'),
            'subtotal' => $items->sum('total'),
            'discount' => 0,
            'payment_method' => 'mobile money',
            'status' => collect(['pending', 'confirmed', 'shipped', 'delivered'])->random(),
            'created_at' => now()->subDays($id),
            'delivery_date' => now()->addDays(5),
            'shipping_method' => 'Livraison express',
            'shipping_address' => 'Plateau, Dakar',
            'customer_name' => 'Client Démo',
            'customer_email' => 'client.demo@example.com',
            'customer_phone' => '+221770000000',
            'customer' => new Fluent([
                'name' => 'Client Démo',
                'email' => 'client.demo@example.com',
                'phone' => '+221770000000',
                'address' => 'Plateau, Dakar',
            ]),
            'status_history' => collect([
                new Fluent([
                    'status' => 'pending',
                    'updated_at' => now()->subDays(3),
                    'user' => new Fluent(['name' => 'Système']),
                ]),
                new Fluent([
                    'status' => 'confirmed',
                    'updated_at' => now()->subDays(2),
                    'user' => new Fluent(['name' => 'Fatou Ndiaye']),
                ]),
            ]),
            'internal_notes' => collect([
                new Fluent([
                    'content' => 'Livrer avant midi.',
                    'created_at' => now()->subDay(),
                    'user' => new Fluent(['name' => 'Cheikh Bass']),
                ]),
            ]),
        ]);
    }
}
