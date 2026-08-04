<x-shop-layout title="Carrito">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Tu carrito</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($items->isEmpty())
            <p class="text-white/50">Tu carrito está vacío.</p>
            <a href="{{ route('products.index') }}" class="text-cyan-300 hover:text-fuchsia-300 transition mt-2 inline-block">Ver catálogo &rarr;</a>
        @else
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl divide-y divide-white/10 shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
                @foreach ($items as $item)
                    <div class="p-4 flex items-center gap-4">
                        <div class="w-16 h-16 bg-black/30 rounded-xl flex items-center justify-center shrink-0 overflow-hidden">
                            @if ($item['product']->imageUrl())
                                <img src="{{ $item['product']->imageUrl() }}" alt="{{ $item['product']->name }}" class="object-cover w-full h-full">
                            @else
                                <svg class="w-8 h-8 text-white/20" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="14" rx="1.5" />
                                </svg>
                            @endif
                        </div>

                        <div class="flex-1">
                            <a href="{{ route('products.show', $item['product']) }}" class="font-medium text-white hover:text-cyan-300 transition">
                                {{ $item['product']->name }}
                            </a>
                            <p class="text-sm text-white/40">${{ number_format($item['product']->price, 2) }} c/u</p>
                        </div>

                        <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="{{ $item['product']->stock }}"
                                   class="w-16 rounded-xl bg-white/5 border-white/15 text-white text-sm shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50"
                                   onchange="this.form.submit()">
                        </form>

                        <p class="w-24 text-right font-bold bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent">${{ number_format($item['subtotal'], 2) }}</p>

                        <form method="POST" action="{{ route('cart.destroy', $item['product']) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-pink-400 hover:text-pink-300 transition">Quitar</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-between">
                <a href="{{ route('products.index') }}" class="text-cyan-300 hover:text-fuchsia-300 transition">&larr; Seguir comprando</a>

                <div class="text-right">
                    <p class="text-lg font-bold text-white">Total: <span class="bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent">${{ number_format($total, 2) }}</span></p>
                    <a href="{{ route('checkout.index') }}" class="mt-2 inline-block px-6 py-2.5 bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white font-bold rounded-full shadow-[0_0_20px_rgba(217,70,239,0.5)] hover:shadow-[0_0_35px_rgba(217,70,239,0.8)] hover:scale-105 transition">
                        Ir a pagar
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-shop-layout>
