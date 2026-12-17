<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\PrintType;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Super Admin
        User::create([
            'name' => 'Super Admin SablonHub',
            'email' => 'admin@sablonhub.com',
            'phone' => '6281200000001',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // 2. Akun Contoh Owner Mitra (Sudah Approved)
        $owner = User::create([
            'name' => 'Owner ELVORN',
            'email' => 'owner@elvorn.com',
            'phone' => '6281200000002',
            'role' => 'owner',
            'password' => Hash::make('password'),
        ]);

        $shop = Shop::create([
            'user_id' => $owner->id,
            'name' => 'ELVORN Studio',
            'slug' => 'elvorn-studio',
            'city' => 'Bandung',
            'whatsapp' => '6281200000002',
            'description' => 'Spesialis sablon plastisol manual & DTF high-density untuk brand clothing dan komunitas.',
            'status' => 'approved',
            'default_daily_quota' => 50,
        ]);

        // Bahan & Jenis Sablon Default untuk ELVORN Studio
        Material::insert([
            ['shop_id' => $shop->id, 'name' => 'Cotton Combed 30s', 'price' => 38000, 'created_at' => now(), 'updated_at' => now()],
            ['shop_id' => $shop->id, 'name' => 'Cotton Combed 24s', 'price' => 43000, 'created_at' => now(), 'updated_at' => now()],
            ['shop_id' => $shop->id, 'name' => 'Heavyweight Cotton 16s', 'price' => 55000, 'created_at' => now(), 'updated_at' => now()],
        ]);

        PrintType::insert([
            ['shop_id' => $shop->id, 'name' => 'Plastisol Ink', 'price' => 18000, 'created_at' => now(), 'updated_at' => now()],
            ['shop_id' => $shop->id, 'name' => 'DTF (Direct to Film)', 'price' => 15000, 'created_at' => now(), 'updated_at' => now()],
            ['shop_id' => $shop->id, 'name' => 'Rubber / GL', 'price' => 12000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
