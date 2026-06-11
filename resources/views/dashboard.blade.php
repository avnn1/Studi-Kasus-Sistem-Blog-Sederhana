<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold gradient-text">Dashboard</h2>
        <p class="text-gray-500 text-sm mt-1">Selamat datang kembali, {{ Auth::user()->name }}!</p>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Card -->
            <div class="glass-card p-8 mb-8 animate-fade-in-up">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-indigo-500/25">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-100">Halo, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-gray-400 text-sm mt-1">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <!-- Total Posts -->
                <div class="glass-card p-6 animate-fade-in-up stagger-1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-indigo-500/15 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-100">{{ Auth::user()->posts()->count() }}</p>
                            <p class="text-xs text-gray-500 font-medium">Artikel Saya</p>
                        </div>
                    </div>
                </div>

                <!-- Total Comments -->
                <div class="glass-card p-6 animate-fade-in-up stagger-2">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-cyan-500/15 flex items-center justify-center">
                            <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-100">{{ Auth::user()->comments()->count() }}</p>
                            <p class="text-xs text-gray-500 font-medium">Komentar Saya</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="glass-card p-6 animate-fade-in-up stagger-3">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-violet-500/15 flex items-center justify-center">
                            <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-200">Aksi Cepat</p>
                            <div class="flex gap-2 mt-2">
                                <a href="{{ route('posts.create') }}" class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors font-medium">Tulis Artikel →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
