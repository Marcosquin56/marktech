<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'status', 'total', 'stripe_checkout_session_id', 'stripe_payment_intent_id',
    'shipping_method', 'shipping_name', 'shipping_phone', 'shipping_address',
    'shipping_city', 'shipping_state', 'shipping_postal_code',
    'shipping_cost', 'discount_amount', 'coupon_code',
])]
class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_CANCELLED = 'cancelled';

    public const SHIPPING_DELIVERY = 'delivery';

    public const SHIPPING_PICKUP = 'pickup';

    public const DELIVERY_FEE = 9.99;

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'discount_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }
}
