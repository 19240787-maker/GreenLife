<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== DATABASE SUMMARY ===\n";
echo "Users:    " . \App\Models\User::count() . "\n";
echo "Roles:    " . \App\Models\Role::count() . "\n";
echo "Products: " . \App\Models\Product::count() . "\n";
echo "Services: " . \App\Models\Service::count() . "\n";
echo "Galleries:" . \App\Models\Gallery::count() . "\n";

echo "\n=== USERS & ROLES ===\n";
foreach (\App\Models\User::with('roles')->get() as $u) {
    $role = $u->roles->first()?->name ?? 'no role';
    echo "  [{$role}] {$u->name} <{$u->email}>\n";
}

echo "\n=== ROLES & PERMISSIONS ===\n";
foreach (\App\Models\Role::with('permissions')->get() as $r) {
    $perms = $r->permissions->pluck('name')->join(', ');
    echo "  {$r->name}: {$perms}\n";
}

echo "\n=== PRODUCTS ===\n";
foreach (\App\Models\Product::with('category')->get() as $p) {
    echo "  [{$p->product_code}] {$p->name} - Rp " . number_format($p->price, 0, ',', '.') . "\n";
}
