<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CouponFactory extends Factory
{
    public function definition(): array
    {
        $type = $this->faker->randomElement(['percent', 'fixed']);

        return [
            'code' => strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4)),
            'discount_type' => $type,
            'discount_value' => $type === 'percent'
                ? $this->faker->randomElement([5, 10, 15, 20, 25, 50])
                : $this->faker->randomElement([5000, 10000, 25000, 50000, 100000]),
            'min_order' => $this->faker->randomElement([0, 50000, 100000, 200000, 500000]),
            'expires_at' => $this->faker->randomElement([
                now()->addDays(7),
                now()->addDays(30),
                now()->addDays(90),
                now()->subDays(10), // sudah expired
                now()->subDays(30), // sudah expired
            ]),
            'usage_limit' => $this->faker->randomElement([10, 25, 50, 100, 999]),
            'used_count' => 0,
        ];
    }

    public function active(): static
    {
        return $this->state([
            'expires_at' => now()->addDays(rand(7, 90)),
        ]);
    }

    public function expired(): static
    {
        return $this->state([
            'expires_at' => now()->subDays(rand(1, 60)),
        ]);
    }
}
