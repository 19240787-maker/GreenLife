<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // ── Permissions ──────────────────────────────────────────────
        $allPermissions = [
            ['name' => 'manage_products',  'description' => 'Kelola produk'],
            ['name' => 'manage_orders',    'description' => 'Kelola transaksi'],
            ['name' => 'manage_services',  'description' => 'Kelola layanan'],
            ['name' => 'manage_galleries', 'description' => 'Kelola foto galeri'],
            ['name' => 'manage_contacts',  'description' => 'Kelola pesan kontak'],
            ['name' => 'manage_reports',   'description' => 'Lihat laporan'],
            ['name' => 'manage_users',     'description' => 'Kelola pengguna & role'],
        ];

        $permObjs = [];
        foreach ($allPermissions as $p) {
            $permObjs[$p['name']] = Permission::create($p);
        }

        // ── Role: user ────────────────────────────────────────────────
        Role::create([
            'name'        => 'user',
            'description' => 'Pelanggan biasa, akses frontend saja',
        ]);
        // user tidak punya permission ke admin panel

        // ── Role: admin ───────────────────────────────────────────────
        $adminRole = Role::create([
            'name'        => 'admin',
            'description' => 'Administrator toko, kelola produk & transaksi',
        ]);

        $adminPermissions = [
            'manage_products',
            'manage_orders',
            'manage_services',
            'manage_galleries',
            'manage_contacts',
            'manage_reports',
        ];
        foreach ($adminPermissions as $pName) {
            $adminRole->permissions()->attach($permObjs[$pName]->id);
        }

        // ── Role: pemilik ─────────────────────────────────────────────
        $pemilikRole = Role::create([
            'name'        => 'pemilik',
            'description' => 'Pemilik bisnis, akses penuh ke semua fitur',
        ]);

        // Pemilik dapat semua permission
        foreach ($permObjs as $perm) {
            $pemilikRole->permissions()->attach($perm->id);
        }
    }
}
