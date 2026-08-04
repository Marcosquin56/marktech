<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Cart;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    /**
     * Create a pending order from the current cart contents.
     *
     * @param  array<string, mixed>  $shipping  shipping_method, shipping_name, shipping_phone,
     *                                          shipping_address, shipping_city, shipping_state, shipping_postal_code
     *
     * @throws RuntimeException if the cart is empty or a product is out of stock
     */
    public function createFromCart(User $user, Cart $cart, array $shipping = [], ?Coupon $coupon = null): Order
    {
        $items = $cart->items();

        if ($items->isEmpty()) {
            throw new RuntimeException('El carrito está vacío.');
        }

        foreach ($items as $item) {
            if ($item['quantity'] > $item['product']->stock) {
                throw new RuntimeException("No hay suficiente stock de \"{$item['product']->name}\".");
            }
        }

        return DB::transaction(function () use ($user, $items, $shipping, $coupon) {
            $subtotal = (float) $items->sum('subtotal');
            $shippingCost = ($shipping['shipping_method'] ?? null) === Order::SHIPPING_DELIVERY
                ? Order::DELIVERY_FEE
                : 0;
            $discount = $coupon ? $coupon->discountFor($subtotal) : 0;

            $order = Order::create([
                'user_id' => $user->id,
                'status' => Order::STATUS_PENDING,
                'total' => $subtotal + $shippingCost - $discount,
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discount,
                'coupon_code' => $coupon?->code,
                ...$shipping,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['product']->price,
                ]);
            }

            if ($coupon) {
                $coupon->increment('times_redeemed');
            }

            return $order;
        });
    }

    /**
     * Mark an order as paid and decrement stock. Safe to call more than once.
     */
    public function markPaid(Order $order, ?string $paymentIntentId): void
    {
        if ($order->isPaid()) {
            return;
        }

        DB::transaction(function () use ($order, $paymentIntentId) {
            $order->loadMissing('items.product');

            foreach ($order->items as $item) {
                Product::where('id', $item->product_id)
                    ->decrement('stock', $item->quantity);
            }

            $order->update([
                'status' => Order::STATUS_PAID,
                'stripe_payment_intent_id' => $paymentIntentId,
            ]);
        });
    }
}
