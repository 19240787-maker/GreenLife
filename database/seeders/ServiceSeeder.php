<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name'        => 'Instalasi Tanaman Kantor',
                'slug'        => 'instalasi-tanaman-kantor',
                'description' => 'Ubah ruang kantor Anda dengan layanan instalasi tanaman profesional kami. Kami merancang dan memasang solusi hijau khusus yang meningkatkan kualitas udara dan kesejahteraan karyawan.',
                'price'       => 2500000,
                'type'        => 'office',
                'features'    => json_encode([
                    'Konsultasi gratis dan penilaian ruangan',
                    'Pemilihan tanaman kustom',
                    'Instalasi profesional',
                    'Instruksi perawatan dan pelatihan',
                    'Garansi 30 hari',
                ]),
                'image'     => null,
                'is_active' => true,
            ],
            [
                'name'        => 'Desain Tanaman Hunian',
                'slug'        => 'desain-tanaman-hunian',
                'description' => 'Bawa alam ke dalam rumah Anda dengan layanan desain tanaman hunian kami. Kami menciptakan ruang hijau yang indah dan rendah perawatan.',
                'price'       => 1500000,
                'type'        => 'residential',
                'features'    => json_encode([
                    'Konsultasi di rumah',
                    'Rekomendasi tanaman personal',
                    'Instalasi dan pengaturan',
                    'Panduan perawatan',
                    'Dukungan tindak lanjut',
                ]),
                'image'     => null,
                'is_active' => true,
            ],
            [
                'name'        => 'Taman Vertikal Perusahaan',
                'slug'        => 'taman-vertikal-perusahaan',
                'description' => 'Berikan dampak visual memukau dengan instalasi taman vertikal untuk lobi, ruang konferensi, dan area resepsionis.',
                'price'       => 8500000,
                'type'        => 'office',
                'features'    => json_encode([
                    'Desain kustom',
                    'Instalasi profesional',
                    'Pengaturan sistem irigasi',
                    'Paket pemeliharaan tersedia',
                    'Termasuk garansi',
                ]),
                'image'     => null,
                'is_active' => true,
            ],
            [
                'name'        => 'Perawatan Tanaman Berkala',
                'slug'        => 'perawatan-tanaman-berkala',
                'description' => 'Layanan perawatan rutin untuk memastikan tanaman Anda selalu sehat dan indah di kantor maupun rumah.',
                'price'       => 500000,
                'type'        => 'residential',
                'features'    => json_encode([
                    'Kunjungan rutin bulanan',
                    'Pemupukan dan penyiraman',
                    'Pemangkasan daun kering',
                    'Laporan kesehatan tanaman',
                ]),
                'image'     => null,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
