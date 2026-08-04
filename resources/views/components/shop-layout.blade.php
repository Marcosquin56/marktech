<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title.' - ' : '' }}{{ config('app.name', 'Laravel') }}</title>

        @php
            $metaDescription = $description ?? 'Componentes de PC con pagos reales, armador de PC automático y un asistente de IA que te ayuda a elegir. Catálogo, checkout y panel de administración funcionales.';
            $metaTitle = isset($title) ? $title.' - '.config('app.name') : config('app.name').' — Componentes de PC';
        @endphp
        <meta name="description" content="{{ $metaDescription }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('app.name') }}">
        <meta property="og:title" content="{{ $metaTitle }}">
        <meta property="og:description" content="{{ $metaDescription }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="{{ $metaTitle }}">
        <meta name="twitter:description" content="{{ $metaDescription }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased text-white">
        @include('partials.neon-background')

        <div class="min-h-screen flex flex-col">
            <nav x-data="{ open: false }" class="bg-black/40 backdrop-blur-xl border-b border-fuchsia-500/20 sticky top-0 z-40">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center gap-8">
                            <a href="{{ route('products.index') }}" class="flex items-center gap-2 text-lg font-extrabold tracking-tight">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-br from-fuchsia-600 to-cyan-500 shadow-[0_0_20px_rgba(217,70,239,0.6)]">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="12" rx="1.5" />
                                        <path stroke-linecap="round" d="M8 20h8M12 16v4" />
                                    </svg>
                                </span>
                                <span class="bg-gradient-to-r from-fuchsia-400 via-purple-300 to-cyan-300 bg-clip-text text-transparent">
                                    {{ config('app.name', 'Tienda') }}
                                </span>
                            </a>

                            <div class="hidden sm:flex sm:items-center sm:gap-6 text-sm font-medium">
                                <a href="{{ route('products.index') }}" class="text-white/70 hover:text-cyan-300 transition">Catálogo</a>
                                <a href="{{ route('pc-builder.index') }}" class="text-white/70 hover:text-cyan-300 transition">Armar mi PC</a>
                                @auth
                                    <a href="{{ route('orders.index') }}" class="text-white/70 hover:text-cyan-300 transition">Mis pedidos</a>
                                    @if (auth()->user()->is_admin)
                                        <a href="{{ url('/admin') }}" class="text-white/70 hover:text-cyan-300 transition">Admin</a>
                                    @endif
                                @endauth
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <a href="{{ route('cart.index') }}" class="relative inline-flex items-center text-white/70 hover:text-cyan-300 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                @if (app(\App\Support\Cart::class)->count() > 0)
                                    <span class="absolute -top-2 -right-2 bg-gradient-to-r from-fuchsia-500 to-pink-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-[0_0_10px_rgba(217,70,239,0.8)]">
                                        {{ app(\App\Support\Cart::class)->count() }}
                                    </span>
                                @endif
                            </a>

                            @auth
                                <x-dropdown align="right" width="48" content-classes="py-1 bg-[#170d29] border border-fuchsia-500/30 rounded-xl shadow-[0_0_30px_rgba(217,70,239,0.25)]">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center px-3 py-2 border border-white/15 text-sm leading-4 font-medium rounded-full text-white bg-white/5 hover:bg-white/10 hover:border-fuchsia-400/50 focus:outline-none transition ease-in-out duration-150">
                                            <div>{{ Auth::user()->name }}</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <a href="{{ route('orders.index') }}" class="block w-full px-4 py-2 text-start text-sm text-white/80 hover:bg-fuchsia-500/10 hover:text-cyan-300 transition">Mis pedidos</a>
                                        <a href="{{ route('payment-methods.index') }}" class="block w-full px-4 py-2 text-start text-sm text-white/80 hover:bg-fuchsia-500/10 hover:text-cyan-300 transition">Métodos de pago</a>
                                        <a href="{{ route('profile.edit') }}" class="block w-full px-4 py-2 text-start text-sm text-white/80 hover:bg-fuchsia-500/10 hover:text-cyan-300 transition">Perfil</a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <a href="{{ route('logout') }}"
                                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                                    class="block w-full px-4 py-2 text-start text-sm text-white/80 hover:bg-fuchsia-500/10 hover:text-cyan-300 transition cursor-pointer">
                                                Salir
                                            </a>
                                        </form>
                                    </x-slot>
                                </x-dropdown>
                            @else
                                <a href="{{ route('login') }}" class="text-sm text-white/70 hover:text-cyan-300 transition">Ingresar</a>
                                <a href="{{ route('register') }}" class="text-sm px-4 py-1.5 rounded-full bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white font-semibold shadow-[0_0_15px_rgba(217,70,239,0.5)] hover:shadow-[0_0_25px_rgba(217,70,239,0.8)] hover:scale-105 transition">Registrarse</a>
                            @endauth
                        </div>
                    </div>

                    <div class="sm:hidden flex items-center gap-4 pb-3 text-sm font-medium overflow-x-auto">
                        <a href="{{ route('products.index') }}" class="text-white/70 hover:text-cyan-300 whitespace-nowrap">Catálogo</a>
                        <a href="{{ route('pc-builder.index') }}" class="text-white/70 hover:text-cyan-300 whitespace-nowrap">Armar mi PC</a>
                        @auth
                            <a href="{{ route('orders.index') }}" class="text-white/70 hover:text-cyan-300 whitespace-nowrap">Mis pedidos</a>
                        @endauth
                    </div>
                </div>
            </nav>

            @isset($header)
                <header class="bg-white/5 backdrop-blur border-b border-white/10">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                @if (session('status'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                        <div class="bg-cyan-500/10 border border-cyan-400/40 text-cyan-200 text-sm rounded-xl p-4 shadow-[0_0_20px_rgba(34,211,238,0.15)]">
                            {{ session('status') }}
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                        <div class="bg-pink-500/10 border border-pink-400/40 text-pink-200 text-sm rounded-xl p-4 shadow-[0_0_20px_rgba(236,72,153,0.15)]">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                {{ $slot }}
            </main>

            <footer class="border-t border-white/10 py-8 mt-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
                    <div class="flex flex-col sm:flex-row justify-between gap-2 text-sm text-white/40">
                        <span>{{ config('app.name') }} &mdash; proyecto de portfolio, pagos en modo test.</span>
                        <span>Hecho con Laravel {{ app()->version() }}</span>
                    </div>
                    <div class="flex gap-4 text-xs text-white/30">
                        <a href="{{ route('legal.terms') }}" class="hover:text-cyan-300 transition">Términos y condiciones</a>
                        <a href="{{ route('legal.privacy') }}" class="hover:text-cyan-300 transition">Política de privacidad</a>
                    </div>
                </div>
            </footer>
        </div>

        <a
            href="https://wa.me/595983472180"
            target="_blank"
            rel="noreferrer"
            aria-label="Escribinos por WhatsApp"
            class="fixed bottom-5 left-5 z-50 flex items-center justify-center w-14 h-14 rounded-full bg-[#25D366] shadow-[0_0_20px_rgba(37,211,102,0.6)] hover:shadow-[0_0_35px_rgba(37,211,102,0.9)] hover:scale-105 transition ease-in-out duration-150"
        >
            <svg viewBox="0 0 32 32" class="w-8 h-8 fill-white" aria-hidden="true">
                <path d="M16.004 0C7.164 0 0 7.163 0 16.001c0 2.82.738 5.566 2.14 7.984L0 32l8.2-2.15a15.94 15.94 0 0 0 7.804 2.05h.004c8.838 0 16.001-7.163 16.001-16.002C32.009 7.163 24.846 0 16.004 0Zm0 29.279a13.23 13.23 0 0 1-6.751-1.849l-.484-.288-4.865 1.276 1.299-4.74-.315-.487a13.24 13.24 0 0 1-2.03-7.19c0-7.31 5.947-13.256 13.257-13.256 3.541 0 6.87 1.379 9.376 3.885a13.17 13.17 0 0 1 3.879 9.378c-.001 7.31-5.948 13.271-13.366 13.271Zm7.267-9.93c-.398-.199-2.356-1.163-2.722-1.296-.365-.133-.63-.199-.895.199-.265.398-1.028 1.296-1.26 1.561-.232.266-.464.299-.862.1-.398-.2-1.68-.619-3.2-1.973-1.183-1.055-1.981-2.358-2.213-2.756-.232-.398-.025-.613.175-.812.179-.178.398-.464.597-.696.2-.232.266-.398.398-.663.133-.266.066-.498-.033-.696-.1-.199-.895-2.156-1.226-2.953-.323-.776-.65-.671-.895-.683a17.2 17.2 0 0 0-.762-.014c-.265 0-.696.1-1.06.498-.365.398-1.392 1.36-1.392 3.318s1.425 3.85 1.623 4.116c.199.266 2.804 4.28 6.792 6.002.949.41 1.689.655 2.266.838.952.303 1.818.26 2.503.158.764-.114 2.356-.964 2.688-1.895.331-.93.331-1.729.232-1.895-.1-.166-.365-.266-.763-.465Z"/>
            </svg>
        </a>

        <livewire:ai-assistant />

        @livewireScripts
    </body>
</html>
