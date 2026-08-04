<x-shop-layout :title="'Pedido #'.$order->id">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Pedido #{{ $order->id }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('orders.index') }}" class="text-sm text-cyan-300 hover:text-fuchsia-300 transition">&larr; Mis pedidos</a>

        <div class="mt-4 bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
            <div class="flex items-center justify-between mb-4">
                <span @class([
                    'px-3 py-1 rounded-full text-xs font-semibold border',
                    'bg-cyan-500/10 text-cyan-300 border-cyan-400/30' => $order->status === \App\Models\Order::STATUS_PAID,
                    'bg-fuchsia-500/10 text-fuchsia-300 border-fuchsia-400/30' => $order->status === \App\Models\Order::STATUS_PENDING,
                    'bg-pink-500/10 text-pink-300 border-pink-400/30' => in_array($order->status, [\App\Models\Order::STATUS_FAILED, \App\Models\Order::STATUS_CANCELLED]),
                ])>
                    {{ ucfirst($order->status) }}
                </span>
                <span class="text-sm text-white/40">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>

            <div class="divide-y divide-white/10">
                @foreach ($order->items as $item)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-medium text-white">{{ $item->product->name }}</p>
                            <p class="text-sm text-white/40">{{ $item->quantity }} x ${{ number_format($item->unit_price, 2) }}</p>
                        </div>
                        <p class="font-semibold text-white">${{ number_format($item->subtotal(), 2) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 pt-4 border-t border-white/10 space-y-1 text-sm text-white/60">
                @if ($order->shipping_cost > 0)
                    <div class="flex justify-between"><span>Envío</span><span>${{ number_format($order->shipping_cost, 2) }}</span></div>
                @endif
                @if ($order->discount_amount > 0)
                    <div class="flex justify-between text-cyan-300"><span>Descuento ({{ $order->coupon_code }})</span><span>-${{ number_format($order->discount_amount, 2) }}</span></div>
                @endif
            </div>
            <div class="pt-2 flex justify-between font-bold text-white">
                <span>Total</span>
                <span>${{ number_format($order->total, 2) }}</span>
            </div>
        </div>

        <div class="mt-4 bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
            <p class="text-fuchsia-300 font-semibold text-sm mb-1">Entrega</p>
            @if ($order->shipping_method === \App\Models\Order::SHIPPING_DELIVERY)
                <p class="text-white">Envío a domicilio</p>
                <p class="text-white/60 text-sm">{{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} ({{ $order->shipping_postal_code }})</p>
            @else
                <p class="text-white">Retiro en local</p>
            @endif
            <p class="text-white/60 text-sm mt-1">{{ $order->shipping_name }} &middot; {{ $order->shipping_phone }}</p>
        </div>
    </div>
</x-shop-layout>
