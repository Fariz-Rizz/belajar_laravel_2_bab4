<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        // Kupon aktif
        Coupon::factory()->count(10)->active()->create();

        // Kupon expired
        Coupon::factory()->count(5)->expired()->create();

        // Kupon spesial manual
        Coupon::create([
            'code' => 'WELCOME50',
            'discount_type' => 'percent',
            'discount_value' => 50,
            'min_order' => 100000,
            'expires_at' => now()->addDays(30),
            'usage_limit' => 100,
            'used_count' => 0,
        ]);

        Coupon::create([
            'code' => 'HEMAT25RB',
            'discount_type' => 'fixed',
            'discount_value' => 25000,
            'min_order' => 200000,
            'expires_at' => now()->addDays(14),
            'usage_limit' => 50,
            'used_count' => 0,
        ]);

        $this->command->info('✅ ' . Coupon::count() . ' kupon berhasil dibuat.');
    }
}
