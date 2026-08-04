<x-shop-layout :title="$product->name">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">{{ $product->name }}</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('products.index') }}" class="text-sm text-cyan-300 hover:text-fuchsia-300 transition">&larr; Volver al catálogo</a>

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-8 bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
            <div class="aspect-square bg-black/30 rounded-xl flex items-center justify-center overflow-hidden">
                @if ($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="object-cover w-full h-full rounded-xl">
                @else
                    <svg class="w-20 h-20 text-white/20" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="14" rx="1.5" />
                        <path stroke-linecap="round" d="M8 21h8M12 18v3" />
                    </svg>
                @endif
            </div>

            <div>
                <p class="text-sm text-fuchsia-300 font-medium">{{ $product->category->name }}</p>
                <h1 class="text-2xl font-bold text-white mt-1">{{ $product->name }}</h1>

                @if ($product->reviewsCount() > 0)
                    <div class="flex items-center gap-2 mt-2">
                        <div class="flex text-amber-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= round($product->averageRating()) ? 'fill-current' : 'fill-white/10' }}" viewBox="0 0 20 20"><path d="M10 1l2.6 5.9 6.4.6-4.8 4.3 1.4 6.2L10 15l-5.6 3 1.4-6.2L1 7.5l6.4-.6L10 1z"/></svg>
                            @endfor
                        </div>
                        <span class="text-sm text-white/50">{{ $product->averageRating() }} ({{ $product->reviewsCount() }} {{ Str::plural('reseña', $product->reviewsCount()) }})</span>
                    </div>
                @endif

                <p class="text-3xl font-extrabold bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent mt-3">${{ number_format($product->price, 2) }}</p>

                <p class="mt-4 text-white/60 whitespace-pre-line">{{ $product->description }}</p>

                @if ($product->inStock())
                    <p class="mt-2 text-sm text-white/40">{{ $product->stock }} disponibles</p>

                    <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-6 flex items-center gap-3">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                               class="w-20 rounded-xl bg-white/5 border-white/15 text-white shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
                        <button type="submit" class="px-6 py-2.5 rounded-full bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white font-bold shadow-[0_0_20px_rgba(217,70,239,0.5)] hover:shadow-[0_0_35px_rgba(217,70,239,0.8)] hover:scale-105 transition">
                            Agregar al carrito
                        </button>
                    </form>
                @else
                    <p class="mt-6 text-pink-400 font-medium">Sin stock disponible</p>
                @endif
            </div>
        </div>

        <div class="mt-8 bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
            <h2 class="font-bold text-white text-lg mb-4">Reseñas {{ $product->reviewsCount() ? '('.$product->reviewsCount().')' : '' }}</h2>

            @auth
                <form method="POST" action="{{ route('reviews.store', $product) }}" class="mb-6 p-4 rounded-xl bg-white/5 border border-white/10" x-data="{ rating: {{ old('rating', $userReview->rating ?? 5) }} }">
                    @csrf
                    <p class="text-sm font-semibold text-fuchsia-200 mb-2">{{ $userReview ? 'Editá tu reseña' : 'Dejá tu reseña' }}</p>
                    <div class="flex gap-1 mb-3">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button" @click="rating = {{ $i }}" class="p-0.5">
                                <svg class="w-6 h-6" :class="rating >= {{ $i }} ? 'fill-amber-400' : 'fill-white/15'" viewBox="0 0 20 20"><path d="M10 1l2.6 5.9 6.4.6-4.8 4.3 1.4 6.2L10 15l-5.6 3 1.4-6.2L1 7.5l6.4-.6L10 1z"/></svg>
                            </button>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" x-model="rating">
                    <textarea name="comment" rows="2" placeholder="Contanos tu experiencia (opcional)" class="w-full rounded-xl bg-white/5 border-white/15 text-white text-sm shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">{{ old('comment', $userReview->comment ?? '') }}</textarea>
                    @error('rating') <p class="text-pink-400 text-sm mt-1">{{ $message }}</p> @enderror
                    <div class="mt-3 flex items-center gap-3">
                        <button type="submit" class="px-5 py-2 rounded-full bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white text-sm font-bold shadow-[0_0_15px_rgba(217,70,239,0.5)] hover:scale-105 transition">
                            {{ $userReview ? 'Actualizar' : 'Publicar reseña' }}
                        </button>
                    </div>
                </form>
            @else
                <p class="text-white/40 text-sm mb-6"><a href="{{ route('login') }}" class="text-cyan-300 hover:text-fuchsia-300">Iniciá sesión</a> para dejar tu reseña.</p>
            @endauth

            @forelse ($product->reviews as $review)
                <div class="py-3 border-t border-white/10 first:border-t-0 first:pt-0">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-white text-sm">{{ $review->user->name }}</span>
                            <div class="flex text-amber-400">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'fill-current' : 'fill-white/10' }}" viewBox="0 0 20 20"><path d="M10 1l2.6 5.9 6.4.6-4.8 4.3 1.4 6.2L10 15l-5.6 3 1.4-6.2L1 7.5l6.4-.6L10 1z"/></svg>
                                @endfor
                            </div>
                        </div>
                        <span class="text-xs text-white/30">{{ $review->created_at->format('d/m/Y') }}</span>
                    </div>
                    @if ($review->comment)
                        <p class="text-white/60 text-sm mt-1">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <p class="text-white/40 text-sm">Todavía no hay reseñas para este producto.</p>
            @endforelse
        </div>
    </div>
</x-shop-layout>
