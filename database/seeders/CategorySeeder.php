<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tanaman Indoor', 
                'slug' => 'indoor-plants', 
                'description' => 'Tanaman yang sempurna untuk ruang di dalam ruangan'
            ],
            [
                'name' => 'Tanaman Outdoor', 
                'slug' => 'outdoor-plants', 
                'description' => 'Tanaman tangguh untuk taman di luar ruangan'
            ],
            [
                'name' => 'Sukulen', 
                'slug' => 'succulents', 
                'description' => 'Tanaman sukulen yang rendah perawatan'
            ],
            [
                'name' => 'Pemurni Udara', 
                'slug' => 'air-purifying', 
                'description' => 'Tanaman yang membantu membersihkan dan menyegarkan udara'
            ],
            [
                'name' => 'Tanaman Berbunga', 
                'slug' => 'flowering-plants', 
                'description' => 'Berbagai varietas tanaman dengan bunga yang indah'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}