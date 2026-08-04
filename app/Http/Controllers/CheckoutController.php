<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Stripe\StripeClient;

class CheckoutController extends Controller
{
    public function success(Request $request, Order $order, OrderService $orders): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $sessionId = $request->query('session_id');

        if ($sessionId) {
            $stripe = new StripeClient(config('services.stripe.secret'));
            $session = $stripe->checkout->sessions->retrieve($sessionId);

            if ($session->payment_status === 'paid') {
                $orders->markPaid($order, $session->payment_intent);
                app(Cart::class)->clear();
            }
        }

        return view('checkout.success', [
            'order' => $order->fresh(['items.product']),
        ]);
    }

    public function cancel(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status === Order::STATUS_PENDING) {
            $order->update(['status' => Order::STATUS_CANCELLED]);
        }

        return view('checkout.cancel', [
            'order' => $order,
        ]);
    }
}
