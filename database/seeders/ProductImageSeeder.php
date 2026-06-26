<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $imageFiles = [
            'monstera-deliciosa.jpg',
            'snake-plant.jpg',
            'aloe-vera.jpg',
            'pothos.jpg',
            'peace-lily.jpg',
            'fiddle-leaf-fig.jpg',
        ];

        foreach ($products as $index => $product) {
            if (isset($imageFiles[$index])) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'products/' . $imageFiles[$index],
                    'is_primary' => true,
                ]);
            }
        }
    }
}