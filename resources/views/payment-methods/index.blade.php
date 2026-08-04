<x-shop-layout title="Métodos de pago">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Métodos de pago</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <p class="text-sm text-white/50 mb-6">
            Las tarjetas se guardan de forma segura en Stripe cuando marcás "guardar para la próxima" al pagar.
            Nunca almacenamos el número completo ni el CVV en nuestros servidores.
        </p>

        @if (empty($paymentMethods))
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-8 text-center">
                <p class="text-white/50">Todavía no tenés tarjetas guardadas.</p>
                <a href="{{ route('products.index') }}" class="text-cyan-300 hover:text-fuchsia-300 transition mt-2 inline-block">Ir de compras &rarr;</a>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($paymentMethods as $paymentMethod)
                    <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-4 flex items-center justify-between shadow-[0_0_30px_-15px_rgba(217,70,239,0.3)]">
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-8 rounded-md bg-gradient-to-br from-fuchsia-600 to-cyan-500 flex items-center justify-center text-xs font-bold text-white uppercase">
                                {{ $paymentMethod->card->brand }}
                            </span>
                            <div>
                                <p class="text-white font-medium">•••• •••• •••• {{ $paymentMethod->card->last4 }}</p>
                                <p class="text-sm text-white/40">Vence {{ str_pad($paymentMethod->card->exp_month, 2, '0', STR_PAD_LEFT) }}/{{ $paymentMethod->card->exp_year }}</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('payment-methods.destroy', $paymentMethod->id) }}" onsubmit="return confirm('¿Eliminar esta tarjeta?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-pink-400 hover:text-pink-300 transition">Eliminar</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-shop-layout>
