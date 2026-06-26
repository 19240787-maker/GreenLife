<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Pemilik ───────────────────────────────────────────────────
        $pemilik = User::create([
            'name'     => 'Pemilik GreenLife',
            'email'    => 'pemilik@greenlife.com',
            'password' => Hash::make('password123'),
        ]);
        $pemilik->roles()->attach(Role::where('name', 'pemilik')->first()->id);

        // ── Admin ─────────────────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@greenlife.com',
            'password' => Hash::make('password123'),
        ]);
        $admin->roles()->attach(Role::where('name', 'admin')->first()->id);

        // ── User biasa (contoh pelanggan) ─────────────────────────────
        $user = User::create([
            'name'     => 'Pelanggan Demo',
            'email'    => 'user@greenlife.com',
            'password' => Hash::make('password123'),
        ]);
        $user->roles()->attach(Role::where('name', 'user')->first()->id);
    }
}
