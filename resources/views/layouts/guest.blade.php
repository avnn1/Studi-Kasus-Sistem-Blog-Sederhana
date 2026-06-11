<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BlogKu') }}</title>

        <!-- Fonts: Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
            
            <!-- Decorative blobs -->
            <div class="deco-blob w-80 h-80 bg-indigo-600/20 -top-20 -left-20 animate-pulse-glow"></div>
            <div class="deco-blob w-64 h-64 bg-violet-600/15 bottom-10 -right-20 animate-pulse-glow" style="animation-delay: 2s;"></div>

            <div class="relative z-10 w-full flex flex-col items-center">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2 mb-8 group animate-fade-in-up">
                    <svg class="w-10 h-10 text-indigo-400 group-hover:text-indigo-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span class="gradient-text text-2xl font-bold tracking-tight">BlogKu</span>
                </a>

                <!-- Card -->
                <div class="w-full sm:max-w-md glass-card p-8 animate-fade-in-up stagger-2">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
