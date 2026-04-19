<?php
// database/seeders/ProductSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'         => 'Oud Al Layl',
                'description'  => 'Un oud profond et mystérieux aux notes de bois fumé, ambre et musc. Idéal pour les soirées.',
                'price'        => 15000,
                'original_price' => null,
                'category'     => 'homme',
                'stock_status' => 'available',
                'is_featured'  => true,
                'is_promo'     => false,
                'image_url'    => 'https://images.unsplash.com/photo-1541643600914-78b084683702?w=400',
            ],
            [
                'name'         => 'Rose de Dakar',
                'description'  => 'Une rose fraîche et lumineuse, mêlée de jasmin et de vanille douce. Féminité à l\'état pur.',
                'price'        => 12000,
                'original_price' => 16000,
                'category'     => 'femme',
                'stock_status' => 'limited',
                'is_featured'  => true,
                'is_promo'     => true,
                'image_url'    => 'https://images.unsplash.com/photo-1588405748880-12d1d2a59f75?w=400',
            ],
            [
                'name'         => 'Sable d\'Or',
                'description'  => 'Fragrance unisexe évoquant le désert au coucher du soleil. Notes de santal, cèdre et bergamote.',
                'price'        => 18000,
                'original_price' => null,
                'category'     => 'mixte',
                'stock_status' => 'available',
                'is_featured'  => false,
                'is_promo'     => false,
                'image_url'    => 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=400',
            ],
            [
                'name'         => 'Musc Blanc',
                'description'  => 'Musc délicat et enveloppant, avec une touche de vanille et de fleurs blanches. Discret et élégant.',
                'price'        => 9500,
                'original_price' => null,
                'category'     => 'femme',
                'stock_status' => 'available',
                'is_featured'  => false,
                'is_promo'     => false,
                'image_url'    => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=400',
            ],
            [
                'name'         => 'Bois Intense',
                'description'  => 'Composition virile et charismatique. Vétiver, cuir fumé et poivre noir pour l\'homme moderne.',
                'price'        => 20000,
                'original_price' => 25000,
                'category'     => 'homme',
                'stock_status' => 'limited',
                'is_featured'  => true,
                'is_promo'     => true,
                'image_url'    => 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=400',
            ],
            [
                'name'         => 'Fleur de Nuit',
                'description'  => 'Jasmin sauvage, ylang-ylang et fond musqué. Une fragrance féminine intense et enivrante.',
                'price'        => 14000,
                'original_price' => null,
                'category'     => 'femme',
                'stock_status' => 'out',
                'is_featured'  => false,
                'is_promo'     => false,
                'image_url'    => 'https://images.unsplash.com/photo-1587017539504-67cfbddac569?w=400',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}