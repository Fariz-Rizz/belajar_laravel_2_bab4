<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        // Distribusi rating realistis:
        // 40% bintang 5, 30% bintang 4, 20% bintang 3, 10% bintang 1-2
        $ratingPool = array_merge(
            array_fill(0, 40, 5), // 40% bintang 5
            array_fill(0, 30, 4), // 30% bintang 4
            array_fill(0, 20, 3), // 20% bintang 3
            array_fill(0, 6, 2),  // 6% bintang 2
            array_fill(0, 4, 1),  // 4% bintang 1
        );

        $rating = $ratingPool[array_rand($ratingPool)];

        // Komentar sesuai rating
        $comments = [
            5 => [
                'Produk sangat bagus, sesuai ekspektasi!',
                'Kualitas luar biasa, pasti beli lagi!',
                'Pengiriman cepat, produk original, sangat puas!',
                'Recommended banget, tidak mengecewakan!',
            ],
            4 => [
                'Produk bagus, sesuai deskripsi.',
                'Kualitas oke, pengiriman tepat waktu.',
                'Cukup puas dengan pembelian ini.',
                'Bagus, hanya kemasan sedikit lecek.',
            ],
            3 => [
                'Produk lumayan, sesuai harga.',
                'Biasa saja, tidak ada yang istimewa.',
                'Cukup oke lah untuk harganya.',
                'Standar, sesuai ekspektasi.',
            ],
            2 => [
                'Kualitas kurang sesuai ekspektasi.',
                'Agak kecewa dengan produknya.',
                'Tidak sesuai foto, tapi masih bisa dipakai.',
            ],
            1 => [
                'Sangat kecewa, tidak sesuai deskripsi.',
                'Produk rusak saat diterima.',
                'Tidak recommended, kualitas buruk.',
            ],
        ];

        return [
            'user_id' => User::inRandomOrder()->value('id'),
            'product_id' => Product::inRandomOrder()->value('id'),
            'rating' => $rating,
            'comment' => $this->faker->boolean(80)
                ? $comments[$rating][array_rand($comments[$rating])]
                : null,
        ];
    }
}
