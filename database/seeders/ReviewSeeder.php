<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Membuat 300 review...');

        Review::factory()->count(300)->create();

        // Hitung distribusi rating
        $distribution = Review::selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->orderByDesc('rating')
            ->get();

        $this->command->info('✅ 300 review berhasil dibuat.');
        $this->command->table(
            ['Rating', 'Jumlah'],
            $distribution->map(fn($r) => [
                str_repeat('⭐', $r->rating) . ' (' . $r->rating . ')',
                $r->total . ' review'
            ])->toArray()
        );
    }
}
