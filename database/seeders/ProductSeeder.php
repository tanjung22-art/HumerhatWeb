<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'slug' => 'linen-field-cap',
                'name' => 'Linen Field Cap',
                'edition' => 'Edition 01 · Natural Oat',
                'description' => 'Unstructured six-panel silhouette cut from breathable midweight linen.',
                'price_idr' => 485000,
                'stock' => 20,
            ],
            [
                'slug' => 'brushed-felt-bucket',
                'name' => 'Brushed Felt Bucket',
                'edition' => 'Edition 02 · Warm Stone',
                'description' => 'Soft crown with stitched brim designed for cool mornings and quiet travel.',
                'price_idr' => 640000,
                'stock' => 12,
            ],
            [
                'slug' => 'raw-canvas-chore-hat',
                'name' => 'Raw Canvas Chore Hat',
                'edition' => 'Edition 03 · Olive Moss',
                'description' => 'Structured everyday headwear finished with tonal cotton tape inside.',
                'price_idr' => 530000,
                'stock' => 18,
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}