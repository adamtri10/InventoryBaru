<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => User::SUPER_ADMIN_EMAIL],
            [
                'name' => 'Super Admin',
                'role' => 'admin',
                'password' => null,
                'email_verified_at' => now(),
            ],
        );

        $admin->forceFill([
            'role' => 'admin',
            'password' => null,
            'email_verified_at' => $admin->email_verified_at ?: now(),
        ])->save();

        Item::query()->firstOrCreate(
            ['sku' => 'BRG-001'],
            [
                'name' => 'Kertas A4',
                'category' => 'ATK',
                'price' => 55000,
                'unit' => 'rim',
                'stock' => 12,
                'minimum_stock' => 5,
                'weight' => 2500,
                'status' => 'aktif',
                'location' => 'Gudang Utama',
            ],
        );
    }
}
