<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            'HP',
            'DELL',
            'LENOVO',
            'ASUS',
            'MACBOOK',
            'GAMER',
        ])->mapWithKeys(fn($name) => [$name => Category::firstOrCreate(['name' => $name])->id]);

        $products = [
            [
                'name' => 'HP EliteBook 840 G6',
                'description' => "Facteur de forme : Ordinateur portable\nProcesseur : Intel Core i5 8365U 4 Cores 8 Threads 1.6-4.1 GHz\nMémoire Vive : 16Go - DDR4\nDisque stockage : 512Go M.2 PCIe\n...etc",
                'price' => 220000,
                'category' => 'HP',
                'image' => '1733335921_840 G6.jpg',
            ],
            [
                'name' => 'HP ProBook Tactile',
                'description' => "Écran tactile de haute résolution de 13 à 15 pouces, technologie antireflet, processeurs Intel Core i5/i7.",
                'price' => 200000,
                'category' => 'HP',
                'image' => '1733334871_PROBOKK.jpg',
            ],
            [
                'name' => 'HP Elite x2 1030',
                'description' => "Écran tactile de 12,5 pouces Full HD, processeurs Intel Core i5/i7, SSD 256-512 Go, design hybride.",
                'price' => 250000,
                'category' => 'HP',
                'image' => '1733335396_1030.jpg',
            ],
            [
                'name' => 'HP EliteBook 840',
                'description' => "Ordinateur portable professionnel, écran 14 pouces Full HD, options Intel Core i5/i7, sécurité avancée.",
                'price' => 180000,
                'category' => 'HP',
                'image' => '1733336210_ELI.jpg',
            ],
            [
                'name' => 'HP EliteBook Reconditionné',
                'description' => "Châssis en aluminium, performances professionnelles, garantie 1 an, parfait pour les déplacements.",
                'price' => 185000,
                'category' => 'HP',
                'image' => 'BOOK.jpg',
            ],
            [
                'name' => 'HP 1030 Convertible',
                'description' => "Convertible élégant avec écran tactile, processeurs Intel Core, idéal pour les professionnels.",
                'price' => 250000,
                'category' => 'HP',
                'image' => 'HPY.jpg',
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['name' => $data['name']],
                [
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'category_id' => $categories[$data['category']],
                    'image' => $data['image'],
                ],
            );
        }
    }
}
