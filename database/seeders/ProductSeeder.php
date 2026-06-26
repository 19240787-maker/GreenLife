<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Disable boot auto-generate so we assign codes manually
        $indoor    = Category::where('slug', 'indoor-plants')->first();
        $succulent = Category::where('slug', 'succulents')->first();
        $airPurify = Category::where('slug', 'air-purifying')->first();
        $flowering = Category::where('slug', 'flowering-plants')->first();
        $outdoor   = Category::where('slug', 'outdoor-plants')->first();

        $products = [
            // Indoor: IND
            ['code' => 'IND-001', 'cat' => $indoor->id,    'name' => 'Monstera Deliciosa',  'slug' => 'monstera-deliciosa',  'price' => 150000, 'stock' => 25, 'size' => 'Medium', 'featured' => true,  'desc' => 'Tanaman tropis menakjubkan dengan daun besar berkilau dan lubang alami.',               'care' => 'Siram saat 5cm atas tanah kering. Cahaya terang tidak langsung.'],
            ['code' => 'IND-002', 'cat' => $indoor->id,    'name' => 'Pothos',               'slug' => 'pothos',               'price' => 75000,  'stock' => 35, 'size' => 'Small',  'featured' => false, 'desc' => 'Tanaman merambat daun hati untuk keranjang gantung (Sirih Gading).',                    'care' => 'Siram saat tanah kering. Cocok berbagai kondisi cahaya.'],
            ['code' => 'IND-003', 'cat' => $indoor->id,    'name' => 'Fiddle Leaf Fig',      'slug' => 'fiddle-leaf-fig',      'price' => 250000, 'stock' => 15, 'size' => 'Large',  'featured' => true,  'desc' => 'Tanaman tren dengan daun besar berbentuk biola (Ketapang Biola).',                     'care' => 'Siram tiap minggu. Butuh cahaya terang tersaring.'],
            // Air Purifying: AIR
            ['code' => 'AIR-001', 'cat' => $airPurify->id, 'name' => 'Snake Plant',          'slug' => 'snake-plant',          'price' => 85000,  'stock' => 40, 'size' => 'Small',  'featured' => true,  'desc' => 'Tanaman pemurni udara, sangat mudah dirawat (Lidah Mertua).',                          'care' => 'Siram setiap 2–3 minggu. Tahan cahaya rendah.'],
            ['code' => 'AIR-002', 'cat' => $airPurify->id, 'name' => 'Peace Lily',           'slug' => 'peace-lily',           'price' => 120000, 'stock' => 30, 'size' => 'Medium', 'featured' => true,  'desc' => 'Tanaman elegan bunga putih dengan kemampuan pemurni udara.',                           'care' => 'Jaga tanah lembap. Cahaya rendah–sedang.'],
            // Succulents: SUK
            ['code' => 'SUK-001', 'cat' => $succulent->id, 'name' => 'Aloe Vera',            'slug' => 'aloe-vera',            'price' => 65000,  'stock' => 50, 'size' => 'Small',  'featured' => true,  'desc' => 'Sukulen obat dengan gel penyembuh di dalam daun (Lidah Buaya).',                       'care' => 'Siram dalam tapi jarang. Sinar matahari terang tidak langsung.'],
            // Flowering: BUN
            ['code' => 'BUN-001', 'cat' => $flowering->id, 'name' => 'Anthurium',            'slug' => 'anthurium',            'price' => 185000, 'stock' => 20, 'size' => 'Medium', 'featured' => true,  'desc' => 'Tanaman berbunga merah menawan, cocok sebagai dekorasi ruangan.',                       'care' => 'Siram 2x seminggu. Cahaya sedang, hindari sinar langsung.'],
            // Outdoor: OUT
            ['code' => 'OUT-001', 'cat' => $outdoor->id,   'name' => 'Bougainvillea',        'slug' => 'bougainvillea',        'price' => 95000,  'stock' => 30, 'size' => 'Medium', 'featured' => false, 'desc' => 'Tanaman merambat berwarna-warni yang indah untuk taman luar.',                         'care' => 'Siram rutin, butuh sinar matahari penuh.'],
        ];

        foreach ($products as $p) {
            DB::table('products')->insert([
                'product_code'      => $p['code'],
                'category_id'       => $p['cat'],
                'name'              => $p['name'],
                'slug'              => $p['slug'],
                'description'       => $p['desc'],
                'care_instructions' => $p['care'],
                'price'             => $p['price'],
                'stock'             => $p['stock'],
                'size'              => $p['size'],
                'plant_type'        => 'Indoor',
                'is_featured'       => $p['featured'] ? 1 : 0,
                'is_active'         => 1,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }
}
