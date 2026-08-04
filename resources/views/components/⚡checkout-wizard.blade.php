<?php

use App\Models\Coupon;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\StripeCustomerService;
use App\Support\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Stripe\StripeClient;

new #[Layout('components.shop-layout', ['title' => 'Checkout'])] class extends Component
{
    public int $step = 1;

    public string $shipping_name = '';

    public string $shipping_phone = '';

    public string $shipping_address = '';

    public string $shipping_city = '';

    public string $shipping_state = '';

    public string $shipping_postal_code = '';

    public string $shipping_method = 'delivery';

    public string $coupon_input = '';

    public ?string $applied_coupon = null;

    public ?string $coupon_error = null;

    public function mount(): void
    {
        $this->shipping_name = (string) Auth::user()->name;

        if (app(Cart::class)->isEmpty()) {
            $this->redirectRoute('cart.index');
        }
    }

    #[Computed]
    public function subtotal(): float
    {
        return (float) app(Cart::class)->total();
    }

    #[Computed]
    public function shippingCost(): float
    {
        return $this->shipping_method === Order::SHIPPING_DELIVERY ? Order::DELIVERY_FEE : 0.0;
    }

    #[Computed]
    public function discount(): float
    {
        if (! $this->applied_coupon) {
            return 0.0;
        }

        $coupon = Coupon::where('code', $this->applied_coupon)->first();

        return $coupon ? $coupon->discountFor($this->subtotal) : 0.0;
    }

    #[Computed]
    public function total(): float
    {
        return max(0, $this->subtotal + $this->shippingCost - $this->discount);
    }

    public function applyCoupon(): void
    {
        $this->coupon_error = null;

        $code = strtoupper(trim($this->coupon_input));

        if ($code === '') {
            return;
        }

        $coupon = Coupon::where('code', $code)->first();

        if (! $coupon || ! $coupon->isValid()) {
            $this->coupon_error = 'Ese cupón no es válido o venció.';
            $this->applied_coupon = null;

            return;
        }

        $this->applied_coupon = $coupon->code;
        $this->coupon_input = '';
    }

    public function removeCoupon(): void
    {
        $this->applied_coupon = null;
        $this->coupon_error = null;
    }

    public function goToStep(int $step): void
    {
        if ($step < $this->step) {
            $this->step = $step;
        }
    }

    public function nextStep(): void
    {
        if ($this->step === 2) {
            $this->validate([
                'shipping_name' => 'required|string|max:255',
                'shipping_phone' => 'required|string|max:30',
            ]);
        }

        if ($this->step === 3 && $this->shipping_method === Order::SHIPPING_DELIVERY) {
            $this->validate([
                'shipping_address' => 'required|string|max:255',
                'shipping_city' => 'required|string|max:120',
                'shipping_state' => 'required|string|max:120',
                'shipping_postal_code' => 'required|string|max:20',
            ]);
        }

        $this->step = min(4, $this->step + 1);
    }

    public function previousStep(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function pay()
    {
        $cart = app(Cart::class);

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $isDelivery = $this->shipping_method === Order::SHIPPING_DELIVERY;

        $coupon = $this->applied_coupon ? Coupon::where('code', $this->applied_coupon)->first() : null;

        if ($coupon && ! $coupon->isValid()) {
            $this->coupon_error = 'Ese cupón dejó de ser válido.';
            $this->applied_coupon = null;

            return;
        }

        try {
            $order = app(OrderService::class)->createFromCart(Auth::user(), $cart, [
                'shipping_method' => $this->shipping_method,
                'shipping_name' => $this->shipping_name,
                'shipping_phone' => $this->shipping_phone,
                'shipping_address' => $isDelivery ? $this->shipping_address : null,
                'shipping_city' => $isDelivery ? $this->shipping_city : null,
                'shipping_state' => $isDelivery ? $this->shipping_state : null,
                'shipping_postal_code' => $isDelivery ? $this->shipping_postal_code : null,
            ], $coupon);
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        $stripe = new StripeClient(config('services.stripe.secret'));

        $lineItems = $order->items->map(fn ($item) => [
            'price_data' => [
                'currency' => 'usd',
                'product_data' => ['name' => $item->product->name],
                'unit_amount' => (int) round($item->unit_price * 100),
            ],
            'quantity' => $item->quantity,
        ])->all();

        if ($order->shipping_cost > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Envío a domicilio'],
                    'unit_amount' => (int) round($order->shipping_cost * 100),
                ],
                'quantity' => 1,
            ];
        }

        $discounts = [];

        if ($order->discount_amount > 0) {
            $stripeCoupon = $stripe->coupons->create([
                'amount_off' => (int) round($order->discount_amount * 100),
                'currency' => 'usd',
                'duration' => 'once',
                'name' => 'Cupón '.$order->coupon_code,
            ]);
            $discounts[] = ['coupon' => $stripeCoupon->id];
        }

        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer' => app(StripeCustomerService::class)->getOrCreateCustomerId(Auth::user()),
            'payment_intent_data' => [
                'setup_future_usage' => 'on_session',
            ],
            'line_items' => $lineItems,
            'discounts' => $discounts,
            'success_url' => route('checkout.success', $order).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel', $order),
            'client_reference_id' => (string) $order->id,
        ]);

        $order->update(['stripe_checkout_session_id' => $session->id]);

        return redirect($session->url);
    }
};
?>

<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Checkout</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Stepper --}}
        <div class="flex items-center justify-between mb-10">
            @foreach (['Productos', 'Datos personales', 'Método de envío', 'Finalizar'] as $index => $label)
                @php $n = $index + 1; @endphp
                <div class="flex-1 flex items-center {{ $n < 4 ? 'after:content-[\'\'] after:flex-1 after:h-px after:mx-2' : '' }} {{ $n < $this->step ? 'after:bg-gradient-to-r after:from-fuchsia-500 after:to-cyan-400' : 'after:bg-white/10' }}">
                    <button type="button" wire:click="goToStep({{ $n }})"
                            @class([
                                'flex flex-col items-center gap-2 shrink-0',
                                'cursor-pointer' => $n < $step,
                            ])>
                        <span @class([
                            'w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold border-2 transition',
                            'bg-gradient-to-br from-fuchsia-600 to-cyan-500 border-transparent text-white shadow-[0_0_15px_rgba(217,70,239,0.5)]' => $n <= $step,
                            'bg-white/5 border-white/15 text-white/40' => $n > $step,
                        ])>
                            {{ $n }}
                        </span>
                        <span @class([
                            'text-xs font-medium whitespace-nowrap',
                            'text-white' => $n <= $step,
                            'text-white/40' => $n > $step,
                        ])>{{ $label }}</span>
                    </button>
                </div>
            @endforeach
        </div>

        <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
            {{-- Step 1: Productos --}}
            @if ($step === 1)
                <h3 class="font-bold text-white text-lg mb-4">Revisá tu pedido</h3>
                <div class="divide-y divide-white/10">
                    @foreach (app(\App\Support\Cart::class)->items() as $item)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-white">{{ $item['product']->name }}</p>
                                <p class="text-sm text-white/40">{{ $item['quantity'] }} x ${{ number_format($item['product']->price, 2) }}</p>
                            </div>
                            <p class="font-semibold text-white">${{ number_format($item['subtotal'], 2) }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 pt-4 border-t border-white/10 flex justify-between font-bold text-white">
                    <span>Total</span>
                    <span class="bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent">${{ number_format(app(\App\Support\Cart::class)->total(), 2) }}</span>
                </div>
            @endif

            {{-- Step 2: Datos personales --}}
            @if ($step === 2)
                <h3 class="font-bold text-white text-lg mb-4">Datos personales</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-fuchsia-200 mb-1">Nombre completo</label>
                        <input type="text" wire:model="shipping_name" class="w-full rounded-xl bg-white/5 border-white/15 text-white shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
                        @error('shipping_name') <p class="text-pink-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-fuchsia-200 mb-1">Teléfono</label>
                        <input type="text" wire:model="shipping_phone" placeholder="+54 9 11 1234-5678" class="w-full rounded-xl bg-white/5 border-white/15 text-white shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
                        @error('shipping_phone') <p class="text-pink-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            {{-- Step 3: Método de envío --}}
            @if ($step === 3)
                <h3 class="font-bold text-white text-lg mb-4">Método de envío</h3>
                <div class="space-y-3">
                    <label @class([
                        'flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition',
                        'border-fuchsia-400/60 bg-fuchsia-500/10' => $shipping_method === 'delivery',
                        'border-white/15 bg-white/5' => $shipping_method !== 'delivery',
                    ])>
                        <input type="radio" wire:model.live="shipping_method" value="delivery" class="text-fuchsia-500 focus:ring-fuchsia-400">
                        <div>
                            <p class="font-medium text-white">Envío a domicilio</p>
                            <p class="text-sm text-white/40">Lo recibís en tu casa</p>
                        </div>
                    </label>
                    <label @class([
                        'flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition',
                        'border-fuchsia-400/60 bg-fuchsia-500/10' => $shipping_method === 'pickup',
                        'border-white/15 bg-white/5' => $shipping_method !== 'pickup',
                    ])>
                        <input type="radio" wire:model.live="shipping_method" value="pickup" class="text-fuchsia-500 focus:ring-fuchsia-400">
                        <div>
                            <p class="font-medium text-white">Retiro en local</p>
                            <p class="text-sm text-white/40">Sin costo de envío</p>
                        </div>
                    </label>

                    @if ($shipping_method === 'delivery')
                        <div class="pt-2 space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-fuchsia-200 mb-1">Dirección</label>
                                <input type="text" wire:model="shipping_address" class="w-full rounded-xl bg-white/5 border-white/15 text-white shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
                                @error('shipping_address') <p class="text-pink-400 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-fuchsia-200 mb-1">Ciudad</label>
                                    <input type="text" wire:model="shipping_city" class="w-full rounded-xl bg-white/5 border-white/15 text-white shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
                                    @error('shipping_city') <p class="text-pink-400 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-fuchsia-200 mb-1">Provincia</label>
                                    <input type="text" wire:model="shipping_state" class="w-full rounded-xl bg-white/5 border-white/15 text-white shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
                                    @error('shipping_state') <p class="text-pink-400 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-fuchsia-200 mb-1">Código postal</label>
                                <input type="text" wire:model="shipping_postal_code" class="w-full sm:w-48 rounded-xl bg-white/5 border-white/15 text-white shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
                                @error('shipping_postal_code') <p class="text-pink-400 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Step 4: Finalizar --}}
            @if ($step === 4)
                <h3 class="font-bold text-white text-lg mb-4">Confirmá tu pedido</h3>
                <div class="space-y-4 text-sm">
                    <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                        <p class="text-fuchsia-300 font-semibold mb-1">Contacto</p>
                        <p class="text-white">{{ $shipping_name }} &middot; {{ $shipping_phone }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                        <p class="text-fuchsia-300 font-semibold mb-1">Entrega</p>
                        @if ($shipping_method === 'delivery')
                            <p class="text-white">Envío a domicilio</p>
                            <p class="text-white/60">{{ $shipping_address }}, {{ $shipping_city }}, {{ $shipping_state }} ({{ $shipping_postal_code }})</p>
                        @else
                            <p class="text-white">Retiro en local</p>
                        @endif
                    </div>

                    <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                        <p class="text-fuchsia-300 font-semibold mb-2">Cupón de descuento</p>
                        @if ($applied_coupon)
                            <div class="flex items-center justify-between">
                                <span class="text-white">"{{ $applied_coupon }}" aplicado</span>
                                <button type="button" wire:click="removeCoupon" class="text-pink-400 hover:text-pink-300 text-xs">Quitar</button>
                            </div>
                        @else
                            <div class="flex gap-2">
                                <input type="text" wire:model="coupon_input" placeholder="Código de cupón" class="flex-1 rounded-xl bg-white/5 border-white/15 text-white text-sm shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
                                <button type="button" wire:click="applyCoupon" class="px-4 py-2 rounded-xl border border-white/20 text-white text-sm hover:border-fuchsia-400/50 hover:bg-white/5 transition">Aplicar</button>
                            </div>
                            @if ($coupon_error)
                                <p class="text-pink-400 text-xs mt-2">{{ $coupon_error }}</p>
                            @endif
                        @endif
                    </div>

                    <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-1.5">
                        <div class="flex justify-between text-white/70">
                            <span>Subtotal</span>
                            <span>${{ number_format($this->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-white/70">
                            <span>Envío</span>
                            <span>{{ $this->shippingCost > 0 ? '$'.number_format($this->shippingCost, 2) : 'Gratis' }}</span>
                        </div>
                        @if ($this->discount > 0)
                            <div class="flex justify-between text-cyan-300">
                                <span>Descuento</span>
                                <span>-${{ number_format($this->discount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between font-bold text-white pt-1.5 border-t border-white/10">
                            <span>Total a pagar</span>
                            <span class="bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent">${{ number_format($this->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <p class="mt-4 text-xs text-white/40 text-center">
                    Modo de prueba: usá la tarjeta 4242 4242 4242 4242, cualquier fecha futura y CVC.
                </p>
            @endif

            <div class="mt-6 flex items-center justify-between">
                @if ($step > 1)
                    <button type="button" wire:click="previousStep" class="px-5 py-2.5 rounded-full border border-white/20 text-white/80 hover:border-cyan-400/60 hover:bg-white/5 transition">
                        &larr; Atrás
                    </button>
                @else
                    <a href="{{ route('cart.index') }}" class="px-5 py-2.5 rounded-full border border-white/20 text-white/80 hover:border-cyan-400/60 hover:bg-white/5 transition">
                        &larr; Volver al carrito
                    </a>
                @endif

                @if ($step < 4)
                    <button type="button" wire:click="nextStep" class="px-6 py-2.5 rounded-full bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white font-bold shadow-[0_0_20px_rgba(217,70,239,0.5)] hover:shadow-[0_0_35px_rgba(217,70,239,0.8)] hover:scale-105 transition">
                        Siguiente &rarr;
                    </button>
                @else
                    <button type="button" wire:click="pay" wire:loading.attr="disabled" class="px-6 py-2.5 rounded-full bg-gradient-to-r from-fuchsia-600 via-purple-600 to-cyan-500 text-white font-bold shadow-[0_0_20px_rgba(217,70,239,0.5)] hover:shadow-[0_0_35px_rgba(217,70,239,0.8)] hover:scale-105 transition disabled:opacity-50">
                        <span wire:loading.remove>Pagar con Stripe</span>
                        <span wire:loading>Procesando...</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
