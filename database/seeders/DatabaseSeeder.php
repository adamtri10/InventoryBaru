<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@inventory.local')],
            [
                'name' => env('ADMIN_NAME', 'Admin Inventory'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'email_verified_at' => now(),
            ],
        );

        Item::query()->firstOrCreate(
            ['sku' => 'BRG-001'],
            [
                'name' => 'Kertas A4',
                'category' => 'ATK',
                'unit' => 'rim',
                'stock' => 12,
                'minimum_stock' => 5,
                'location' => 'Gudang Utama',
            ],
        );
    }
}
