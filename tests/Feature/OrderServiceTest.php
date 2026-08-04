<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_throws_when_cart_is_empty(): void
    {
        $this->expectException(RuntimeException::class);

        app(OrderService::class)->createFromCart(User::factory()->create(), app(Cart::class));
    }

    public function test_it_throws_when_a_product_is_out_of_stock(): void
    {
        $product = Product::factory()->create(['price' => 50, 'stock' => 1]);
        $cart = app(Cart::class);
        $cart->add($product->id, 2);

        $this->expectException(RuntimeException::class);

        app(OrderService::class)->createFromCart(User::factory()->create(), $cart);
    }

    public function test_pickup_orders_have_no_shipping_cost(): void
    {
        $product = Product::factory()->create(['price' => 100, 'stock' => 5]);
        $cart = app(Cart::class);
        $cart->add($product->id, 1);

        $order = app(OrderService::class)->createFromCart(User::factory()->create(), $cart, [
            'shipping_method' => Order::SHIPPING_PICKUP,
        ]);

        $this->assertSame('0.00', $order->shipping_cost);
        $this->assertSame('100.00', $order->total);
    }

    public function test_delivery_orders_add_the_flat_shipping_fee_to_the_total(): void
    {
        $product = Product::factory()->create(['price' => 100, 'stock' => 5]);
        $cart = app(Cart::class);
        $cart->add($product->id, 1);

        $order = app(OrderService::class)->createFromCart(User::factory()->create(), $cart, [
            'shipping_method' => Order::SHIPPING_DELIVERY,
        ]);

        $this->assertSame(number_format(Order::DELIVERY_FEE, 2), $order->shipping_cost);
        $this->assertSame(number_format(100 + Order::DELIVERY_FEE, 2), $order->total);
    }

    public function test_a_valid_coupon_discounts_the_total_and_increments_its_redemption_count(): void
    {
        $product = Product::factory()->create(['price' => 100, 'stock' => 5]);
        $cart = app(Cart::class);
        $cart->add($product->id, 1);

        $coupon = Coupon::factory()->create(['type' => Coupon::TYPE_PERCENT, 'value' => 10]);

        $order = app(OrderService::class)->createFromCart(User::factory()->create(), $cart, [
            'shipping_method' => Order::SHIPPING_PICKUP,
        ], $coupon);

        $this->assertSame('10.00', $order->discount_amount);
        $this->assertSame($coupon->code, $order->coupon_code);
        $this->assertSame('90.00', $order->total);
        $this->assertSame(1, $coupon->fresh()->times_redeemed);
    }
}
