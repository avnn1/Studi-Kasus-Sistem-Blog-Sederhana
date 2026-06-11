<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold text-gray-100 truncate">{{ $post->title }}</h2>
            </div>
            <a href="{{ route('posts.index') }}" class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-gray-400 bg-white/5 border border-white/10 hover:bg-white/10 hover:text-white transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Article -->
            <div class="glass-card p-8 mb-8 animate-fade-in-up">
                <div class="flex flex-wrap items-center gap-4 mb-8 pb-6 border-b border-white/10">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-sm font-bold">
                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-gray-200">{{ $post->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $post->created_at->format('d M Y — H:i') }}</div>
                        </div>
                    </div>

                    @if (Auth::id() === $post->user_id)
                        <div class="flex gap-2 ml-auto">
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

                <div class="text-gray-300 leading-relaxed whitespace-pre-wrap text-base">{{ $post->content }}</div>
            </div>

            <!-- Comments Section -->
            <div id="komentar" class="glass-card p-8 animate-fade-in-up stagger-2">
                <h3 class="text-lg font-bold text-gray-100 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Komentar ({{ $post->comments_count }})
                </h3>

                @if(session('success'))
                    <div class="alert-success mb-6">{{ session('success') }}</div>
                @endif

                {{-- Form komentar utama --}}
                @auth
                    <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-8">
                        @csrf
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white text-xs font-bold shrink-0 mt-1">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <textarea name="comment" rows="3" class="dark-input w-full px-4 py-3 text-sm" placeholder="Tulis komentar Anda..." required></textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('comment')" />
                                <div class="mt-3 flex justify-end">
                                    <button type="submit" class="btn-gradient text-sm cursor-pointer">Kirim Komentar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="rounded-xl bg-white/5 border border-white/10 p-5 mb-8 text-center">
                        <p class="text-gray-400 text-sm">Silakan <a href="{{ route('login') }}" class="text-indigo-400 font-semibold hover:text-indigo-300 transition-colors">Login</a> untuk memberikan komentar.</p>
                    </div>
                @endauth

                {{-- Daftar komentar --}}
                <div class="space-y-4">
                    @forelse ($comments as $comment)
                        @include('posts._comment', ['comment' => $comment, 'post' => $post, 'depth' => 0])
                    @empty
                        <p class="text-gray-600 text-sm italic text-center py-4">Belum ada komentar. Jadilah yang pertama!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
