<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('CODE####')),
            'type' => Coupon::TYPE_PERCENT,
            'value' => fake()->numberBetween(5, 50),
            'is_active' => true,
            'expires_at' => null,
            'max_redemptions' => null,
            'times_redeemed' => 0,
        ];
    }

    public function fixed(float $amount): static
    {
        return $this->state(fn () => [
            'type' => Coupon::TYPE_FIXED,
            'value' => $amount,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'expires_at' => now()->subDay(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }

    public function exhausted(): static
    {
        return $this->state(fn () => [
            'max_redemptions' => 1,
            'times_redeemed' => 1,
        ]);
    }
}
