<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => $this->defaults(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        return redirect()
            ->route('admin.settings.index')
            ->with('status', 'Paramètres enregistrés (simulation).');
    }

    private function defaults(): array
    {
        return [
            'shop' => [
                'name' => config('app.name', 'Electronix Shop'),
                'description' => 'Boutique tech dédiée aux ordinateurs et accessoires.',
                'email' => 'contact@electronix.shop',
                'phone' => '+221 77 000 00 00',
            ],
            'whatsapp' => [
                'number' => config('shop.whatsapp_number', '+221770000000'),
                'default_message' => 'Bonjour, je souhaite en savoir plus sur vos offres.',
                'floating' => true,
            ],
            'payments' => [
                'currency' => config('shop.currency', 'FCFA'),
                'tax_rate' => 18,
                'modes' => ['cash', 'mobile_money'],
            ],
            'seo' => [
                'meta_title' => 'Electronix Shop - Vente PCs, Accessoires & Services',
                'meta_description' => 'Achetez vos ordinateurs, accessoires et services informatiques en un clic avec support WhatsApp.',
            ],
            'notifications' => [
                'order_confirmed' => true,
                'order_delivered' => true,
                'weekly_report' => false,
                'low_stock' => true,
            ],
        ];
    }
}
