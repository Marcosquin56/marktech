<?php

namespace Tests\Unit;

use App\Models\Coupon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_coupon_without_expiry_or_limit_is_valid(): void
    {
        $coupon = Coupon::factory()->create();

        $this->assertTrue($coupon->isValid());
    }

    public function test_inactive_coupon_is_invalid(): void
    {
        $coupon = Coupon::factory()->inactive()->create();

        $this->assertFalse($coupon->isValid());
    }

    public function test_expired_coupon_is_invalid(): void
    {
        $coupon = Coupon::factory()->expired()->create();

        $this->assertFalse($coupon->isValid());
    }

    public function test_coupon_with_no_remaining_redemptions_is_invalid(): void
    {
        $coupon = Coupon::factory()->exhausted()->create();

        $this->assertFalse($coupon->isValid());
    }

    public function test_percent_coupon_computes_discount_as_percentage_of_subtotal(): void
    {
        $coupon = Coupon::factory()->create(['type' => Coupon::TYPE_PERCENT, 'value' => 10]);

        $this->assertSame(14.0, $coupon->discountFor(140.0));
    }

    public function test_fixed_coupon_computes_flat_discount(): void
    {
        $coupon = Coupon::factory()->fixed(20)->create();

        $this->assertSame(20.0, $coupon->discountFor(140.0));
    }

    public function test_discount_never_exceeds_subtotal(): void
    {
        $coupon = Coupon::factory()->fixed(500)->create();

        $this->assertSame(140.0, $coupon->discountFor(140.0));
    }
}
