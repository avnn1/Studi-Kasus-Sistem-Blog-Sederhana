<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BlogKu') }}</title>

        <!-- Fonts: Inter from Google -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
            
            <!-- Decorative blobs -->
            <div class="deco-blob w-96 h-96 bg-indigo-600/20 top-0 -left-48 animate-pulse-glow"></div>
            <div class="deco-blob w-80 h-80 bg-violet-600/15 top-1/3 -right-40 animate-pulse-glow" style="animation-delay: 2s;"></div>
            <div class="deco-blob w-64 h-64 bg-cyan-500/10 bottom-0 left-1/4 animate-pulse-glow" style="animation-delay: 4s;"></div>

            <!-- Content -->
            <div class="relative z-10">
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="border-b border-white/5">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 animate-slide-down">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
