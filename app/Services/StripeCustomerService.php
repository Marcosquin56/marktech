<?php

namespace App\Services;

use App\Models\User;
use Stripe\PaymentMethod;
use Stripe\StripeClient;

class StripeCustomerService
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    /**
     * Get the user's Stripe customer id, creating one if it doesn't exist yet.
     * We only ever store this opaque reference id — Stripe holds the actual card data.
     */
    public function getOrCreateCustomerId(User $user): string
    {
        if ($user->stripe_customer_id) {
            return $user->stripe_customer_id;
        }

        $customer = $this->stripe->customers->create([
            'email' => $user->email,
            'name' => $user->name,
            'metadata' => ['user_id' => $user->id],
        ]);

        $user->update(['stripe_customer_id' => $customer->id]);

        return $customer->id;
    }

    /**
     * @return array<int, PaymentMethod>
     */
    public function listPaymentMethods(User $user): array
    {
        if (! $user->stripe_customer_id) {
            return [];
        }

        return $this->stripe->paymentMethods->all([
            'customer' => $user->stripe_customer_id,
            'type' => 'card',
        ])->data;
    }

    public function detachPaymentMethod(User $user, string $paymentMethodId): void
    {
        $paymentMethod = $this->stripe->paymentMethods->retrieve($paymentMethodId);

        abort_unless($paymentMethod->customer === $user->stripe_customer_id, 403);

        $this->stripe->paymentMethods->detach($paymentMethodId);
    }
}
