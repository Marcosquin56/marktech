<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-white antialiased">
        @include('partials.neon-background')

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <a href="/" class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-fuchsia-600 to-cyan-500 shadow-[0_0_30px_rgba(217,70,239,0.6)]">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="12" rx="1.5" />
                        <path stroke-linecap="round" d="M8 20h8M12 16v4" />
                    </svg>
                </span>
                <span class="text-2xl font-extrabold bg-gradient-to-r from-fuchsia-400 via-purple-300 to-cyan-300 bg-clip-text text-transparent">
                    {{ config('app.name', 'MarkTech') }}
                </span>
            </a>

            <div class="w-full sm:max-w-md mt-8 px-8 py-8 bg-white/5 backdrop-blur-xl border border-white/10 shadow-[0_0_50px_-10px_rgba(168,85,247,0.35)] overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
