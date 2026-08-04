<x-shop-layout title="Pago cancelado">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <div class="text-6xl">✋</div>
        <h1 class="mt-4 text-3xl font-extrabold text-white">Pago cancelado</h1>
        <p class="mt-2 text-white/60">No se completó el pago del pedido #{{ $order->id }}. Podés volver a intentarlo cuando quieras.</p>

        <a href="{{ route('cart.index') }}" class="mt-8 inline-block px-6 py-2.5 bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white font-bold rounded-full shadow-[0_0_20px_rgba(217,70,239,0.5)] hover:shadow-[0_0_35px_rgba(217,70,239,0.8)] hover:scale-105 transition">
            Volver al carrito
        </a>
    </div>
</x-shop-layout>
