<x-shop-layout title="Catálogo">
    @unless (request()->filled('category') || $products->currentPage() > 1)
        <section class="relative border-b border-white/10 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <p class="inline-block px-3 py-1 rounded-full bg-fuchsia-500/10 border border-fuchsia-400/30 text-fuchsia-300 font-semibold text-xs uppercase tracking-widest mb-4">
                        Componentes de PC
                    </p>
                    <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight bg-gradient-to-r from-fuchsia-400 via-purple-300 to-cyan-300 bg-clip-text text-transparent">
                        Armá la PC que necesitás, sin vueltas.
                    </h1>
                    <p class="mt-4 text-white/60 text-lg">
                        Procesadores, placas de video, memorias y todo lo que hace falta para tu próxima build.
                        Elegí tu presupuesto y te armamos la configuración.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('pc-builder.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white font-bold shadow-[0_0_25px_rgba(217,70,239,0.5)] hover:shadow-[0_0_40px_rgba(217,70,239,0.8)] hover:scale-105 transition">
                            Armar mi PC
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        <a href="#catalogo" class="inline-flex items-center px-6 py-3 rounded-full border border-white/20 text-white hover:border-cyan-400/60 hover:bg-white/5 transition">
                            Ver catálogo
                        </a>
                    </div>
                </div>
                <div class="hidden md:flex justify-center">
                    <div class="w-72 h-72 rounded-3xl bg-white/5 backdrop-blur-xl border border-fuchsia-400/30 shadow-[0_0_60px_-10px_rgba(217,70,239,0.5)] flex items-center justify-center">
                        <svg class="w-36 h-36" fill="none" stroke="url(#heroIconGrad)" stroke-width="1.2" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="heroIconGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#e879f9" />
                                    <stop offset="100%" stop-color="#22d3ee" />
                                </linearGradient>
                            </defs>
                            <rect x="3" y="4" width="18" height="14" rx="1.5" />
                            <path stroke-linecap="round" d="M8 21h8M12 18v3M7 8h4v4H7zM14 8h3M14 11h3M14 14h3M7 14h1" />
                        </svg>
                    </div>
                </div>
            </div>
        </section>
    @endunless

    <div id="catalogo" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <form method="GET" action="{{ route('products.index') }}" class="mb-6">
            @if ($activeCategory)
                <input type="hidden" name="category" value="{{ $activeCategory }}">
            @endif
            <div class="relative max-w-md">
                <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-white/40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="M21 21l-4.3-4.3" />
                </svg>
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Buscar productos..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-full bg-white/5 border border-white/15 text-white placeholder-white/30 focus:border-fuchsia-400/50 focus:outline-none focus:ring-2 focus:ring-fuchsia-400/30 transition"
                >
            </div>
        </form>

        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('products.index', $search ? ['q' => $search] : []) }}"
               class="px-4 py-1.5 rounded-full text-sm border transition {{ $activeCategory === '' ? 'bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white border-transparent shadow-[0_0_15px_rgba(217,70,239,0.5)] font-semibold' : 'bg-white/5 text-white/70 border-white/15 hover:border-fuchsia-400/50' }}">
                Todas
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('products.index', array_filter(['category' => $category->slug, 'q' => $search ?: null])) }}"
                   class="px-4 py-1.5 rounded-full text-sm border transition {{ $activeCategory === $category->slug ? 'bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white border-transparent shadow-[0_0_15px_rgba(217,70,239,0.5)] font-semibold' : 'bg-white/5 text-white/70 border-white/15 hover:border-fuchsia-400/50' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @if ($search)
            <p class="text-white/50 text-sm mb-4">
                Resultados para "<span class="text-white">{{ $search }}</span>"
                <a href="{{ route('products.index', array_filter(['category' => $activeCategory ?: null])) }}" class="ml-2 text-cyan-300 hover:text-fuchsia-300">Limpiar &times;</a>
            </p>
        @endif

        @if ($products->isEmpty())
            <p class="text-white/50">No hay productos disponibles.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <a href="{{ route('products.show', $product) }}"
                       class="group relative bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl overflow-hidden hover:border-fuchsia-400/50 hover:shadow-[0_0_30px_-5px_rgba(217,70,239,0.4)] transition">
                        <div class="aspect-square bg-black/30 flex items-center justify-center overflow-hidden">
                            @if ($product->imageUrl())
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="object-cover w-full h-full group-hover:scale-105 transition duration-300">
                            @else
                                <svg class="w-16 h-16 text-white/20" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="14" rx="1.5" />
                                    <path stroke-linecap="round" d="M8 21h8M12 18v3" />
                                </svg>
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="text-xs text-fuchsia-300/80 font-medium">{{ $product->category->name }}</p>
                            <h3 class="font-semibold text-white group-hover:text-cyan-300 transition">{{ $product->name }}</h3>
                            <p class="mt-1 font-bold bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent">${{ number_format($product->price, 2) }}</p>
                            @unless ($product->inStock())
                                <p class="text-xs text-pink-400 mt-1">Sin stock</p>
                            @endunless
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-shop-layout>
