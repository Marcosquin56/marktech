<x-shop-layout title="Pedido confirmado">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        @if ($order->isPaid())
            <div class="text-6xl">✅</div>
            <h1 class="mt-4 text-3xl font-extrabold bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent">¡Gracias por tu compra!</h1>
            <p class="mt-2 text-white/60">Tu pedido #{{ $order->id }} fue confirmado y está siendo procesado.</p>
        @else
            <div class="text-6xl">⏳</div>
            <h1 class="mt-4 text-3xl font-extrabold text-white">Estamos confirmando tu pago</h1>
            <p class="mt-2 text-white/60">
                Tu pedido #{{ $order->id }} quedó registrado. Si el pago ya se procesó en Stripe, se confirmará en unos segundos.
            </p>
        @endif

        <div class="mt-8 bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 text-left shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
            @foreach ($order->items as $item)
                <div class="flex justify-between py-2 border-b border-white/10 last:border-b-0 text-white/80">
                    <span>{{ $item->quantity }} x {{ $item->product->name }}</span>
                    <span>${{ number_format($item->subtotal(), 2) }}</span>
                </div>
            @endforeach
            <div class="pt-3 space-y-1 text-sm text-white/60">
                @if ($order->shipping_cost > 0)
                    <div class="flex justify-between"><span>Envío</span><span>${{ number_format($order->shipping_cost, 2) }}</span></div>
                @endif
                @if ($order->discount_amount > 0)
                    <div class="flex justify-between text-cyan-300"><span>Descuento ({{ $order->coupon_code }})</span><span>-${{ number_format($order->discount_amount, 2) }}</span></div>
                @endif
            </div>
            <div class="flex justify-between pt-3 mt-1 border-t border-white/10 font-bold text-white">
                <span>Total</span>
                <span>${{ number_format($order->total, 2) }}</span>
            </div>
        </div>

        <div class="mt-4 bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 text-left shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
            <p class="text-fuchsia-300 font-semibold text-sm mb-1">Entrega</p>
            @if ($order->shipping_method === \App\Models\Order::SHIPPING_DELIVERY)
                <p class="text-white">Envío a domicilio</p>
                <p class="text-white/60 text-sm">{{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} ({{ $order->shipping_postal_code }})</p>
            @else
                <p class="text-white">Retiro en local</p>
            @endif
            <p class="text-white/60 text-sm mt-1">{{ $order->shipping_name }} &middot; {{ $order->shipping_phone }}</p>
        </div>

        <a href="{{ route('orders.index') }}" class="mt-8 inline-block text-cyan-300 hover:text-fuchsia-300 transition">Ver mis pedidos</a>
    </div>
</x-shop-layout>
