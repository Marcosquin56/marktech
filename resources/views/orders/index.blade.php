<x-shop-layout title="Mis pedidos">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Mis pedidos</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($orders->isEmpty())
            <p class="text-white/50">Todavía no hiciste ningún pedido.</p>
            <a href="{{ route('products.index') }}" class="text-cyan-300 hover:text-fuchsia-300 transition mt-2 inline-block">Ver catálogo &rarr;</a>
        @else
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl divide-y divide-white/10 shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
                @foreach ($orders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="p-4 flex items-center justify-between hover:bg-white/5 transition">
                        <div>
                            <p class="font-medium text-white">Pedido #{{ $order->id }}</p>
                            <p class="text-sm text-white/40">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <span @class([
                                'px-3 py-1 rounded-full text-xs font-semibold border',
                                'bg-cyan-500/10 text-cyan-300 border-cyan-400/30' => $order->status === \App\Models\Order::STATUS_PAID,
                                'bg-fuchsia-500/10 text-fuchsia-300 border-fuchsia-400/30' => $order->status === \App\Models\Order::STATUS_PENDING,
                                'bg-pink-500/10 text-pink-300 border-pink-400/30' => in_array($order->status, [\App\Models\Order::STATUS_FAILED, \App\Models\Order::STATUS_CANCELLED]),
                            ])>
                                {{ ucfirst($order->status) }}
                            </span>
                            <p class="font-semibold text-white mt-1">${{ number_format($order->total, 2) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-shop-layout>
