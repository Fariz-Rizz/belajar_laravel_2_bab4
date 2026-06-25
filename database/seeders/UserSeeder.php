<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->count(20)->create();

        User::factory()->count(10)->unverified()->create();

        $this->command->info('✅ 30 user berhasil dibuat.');
    }
}
