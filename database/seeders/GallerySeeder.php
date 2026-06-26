<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;
use App\Models\Service;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $officeService      = Service::where('slug', 'instalasi-tanaman-kantor')->first();
        $residentialService = Service::where('slug', 'desain-tanaman-hunian')->first();

        $galleries = [
            [
                'service_id'  => $officeService?->id,
                'title'       => 'Modern Office Lobby',
                'description' => 'Instalasi Tanaman Lengkap untuk Startup Teknologi',
                'image_path'  => null,
                'type'        => 'office',
                'is_featured' => true,
                'order'       => 1,
            ],
            [
                'service_id'  => $officeService?->id,
                'title'       => 'Conference Room Greening',
                'description' => 'Tanaman Pemurni Udara untuk Ruang Rapat',
                'image_path'  => null,
                'type'        => 'office',
                'is_featured' => true,
                'order'       => 2,
            ],
            [
                'service_id'  => $residentialService?->id,
                'title'       => 'Living Room Oasis',
                'description' => 'Koleksi Tanaman Tropis untuk Hunian Modern',
                'image_path'  => null,
                'type'        => 'residential',
                'is_featured' => true,
                'order'       => 3,
            ],
            [
                'service_id'  => $residentialService?->id,
                'title'       => 'Bedroom Sanctuary',
                'description' => 'Tanaman Penenang untuk Tidur Lebih Berkualitas',
                'image_path'  => null,
                'type'        => 'residential',
                'is_featured' => true,
                'order'       => 4,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}
