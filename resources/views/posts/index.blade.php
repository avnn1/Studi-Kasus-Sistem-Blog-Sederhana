<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold gradient-text">Beranda Blog</h2>
                <p class="text-gray-500 text-sm mt-1">Temukan artikel menarik dari para penulis kami</p>
            </div>
            @auth
            <a href="{{ route('posts.create') }}" class="btn-gradient">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tulis Artikel
            </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="alert-success mb-6 animate-fade-in-up">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <div class="space-y-5">
                @forelse ($posts as $post)
                    <div class="glass-card p-6 animate-fade-in-up stagger-{{ $loop->iteration }}">
                        <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('posts.show', $post) }}" class="group">
                                    <h3 class="text-xl font-bold text-gray-100 group-hover:text-indigo-400 transition-colors duration-200 mb-2">
                                        {{ $post->title }}
                                    </h3>
                                </a>
                                <p class="text-gray-400 text-sm leading-relaxed mb-4 line-clamp-2">
                                    {{ Str::limit($post->content, 200) }}
                                </p>
                                <div class="flex flex-wrap items-center gap-4 text-xs">
                                    <!-- Author -->
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-[10px] font-bold">
                                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                        </div>
                                        <span class="text-gray-400 font-medium">{{ $post->user->name }}</span>
                                    </div>
                                    <!-- Date -->
                                    <span class="text-gray-600">{{ $post->created_at->diffForHumans() }}</span>
                                    <!-- Comments badge -->
                                    <a href="{{ route('posts.show', $post) }}#komentar" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-white/5 text-gray-400 border border-white/10 hover:bg-indigo-500/10 hover:text-indigo-400 hover:border-indigo-500/20 transition-all cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        {{ $post->comments->count() }}
                                    </a>
                                </div>
                            </div>

                            <!-- Actions -->
                            @if (Auth::id() === $post->user_id)
                                <div class="flex sm:flex-col gap-2 shrink-0">
                                    <a href="{{ route('posts.edit', $post) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-amber-300/80 bg-amber-500/10 border border-amber-500/20 hover:bg-amber-500/20 transition-all cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger inline-flex items-center gap-1.5 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="glass-card p-16 text-center animate-fade-in-up">
                        <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <p class="text-gray-500 text-lg font-medium">Belum ada artikel yang dipublikasikan.</p>
                        <p class="text-gray-600 text-sm mt-1">Jadilah yang pertama menulis artikel!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
