{{-- Recursive comment partial: supports nesting up to 3 levels --}}
@php $maxDepth = 3; @endphp

<div class="animate-fade-in-up {{ $depth > 0 ? 'ml-8 mt-3' : '' }}" id="comment-{{ $comment->id }}"
     x-data="{ editing: false, replying: false }">
    <div class="flex gap-3 p-4 rounded-xl bg-white/[0.03] border border-white/5 hover:bg-white/[0.05] transition-colors group">
        {{-- Avatar --}}
        <div class="w-8 h-8 rounded-full {{ $depth === 0 ? 'bg-gradient-to-br from-slate-600 to-slate-700' : 'bg-gradient-to-br from-cyan-700 to-cyan-800' }} flex items-center justify-center text-white text-xs font-bold shrink-0">
            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
        </div>
        <div class="min-w-0 flex-1">
            {{-- Header --}}
            <div class="flex items-center gap-2 mb-1">
                <span class="text-sm font-semibold text-gray-300">{{ $comment->user->name }}</span>
                @if($comment->parent && $comment->parent->user)
                    <span class="text-xs text-gray-600">membalas</span>
                    <span class="text-xs text-indigo-400/70 font-medium">{{ $comment->parent->user->name }}</span>
                @endif
                <span class="text-xs text-gray-600">{{ $comment->created_at->diffForHumans() }}</span>
            </div>

            {{-- Content (normal view) --}}
            <div x-show="!editing">
                <p class="text-gray-400 text-sm whitespace-pre-wrap">{{ $comment->comment }}</p>

                {{-- Action buttons --}}
                @auth
                <div class="flex items-center gap-3 mt-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    {{-- Reply (semua user yang login bisa balas) --}}
                    @if($depth < $maxDepth)
                    <button @click="replying = !replying" class="text-xs text-gray-500 hover:text-indigo-400 transition-colors cursor-pointer flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                        Balas
                    </button>
                    @endif

                    {{-- Edit & Delete (HANYA pemilik komentar) --}}
                    @if(Auth::id() == $comment->user_id)
                    <button @click="editing = true" class="text-xs text-gray-500 hover:text-amber-400 transition-colors cursor-pointer flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit
                    </button>

                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-gray-500 hover:text-rose-400 transition-colors cursor-pointer flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Hapus
                        </button>
                    </form>
                    @endif
                </div>
                @endauth
            </div>

            {{-- Edit form (inline, hanya pemilik) --}}
            @if(Auth::check() && Auth::id() == $comment->user_id)
            <div x-show="editing" x-cloak>
                <form method="POST" action="{{ route('comments.update', $comment) }}">
                    @csrf
                    @method('PATCH')
                    <textarea name="comment" rows="2" class="dark-input w-full px-3 py-2 text-sm mb-2">{{ $comment->comment }}</textarea>
                    <div class="flex gap-2">
                        <button type="submit" class="btn-gradient text-xs cursor-pointer px-3 py-1.5">Simpan</button>
                        <button type="button" @click="editing = false" class="text-xs text-gray-500 hover:text-gray-300 cursor-pointer">Batal</button>
                    </div>
                </form>
            </div>
            @endif
        </div>
    </div>

    {{-- Reply form (inline) --}}
    @auth
    @if($depth < $maxDepth)
    <div x-show="replying" x-cloak class="ml-11 mt-2">
        <form method="POST" action="{{ route('comments.store', $post) }}">
            @csrf
            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
            <textarea name="comment" rows="2" class="dark-input w-full px-3 py-2 text-sm mb-2" placeholder="Balas ke {{ $comment->user->name }}..." required></textarea>
            <div class="flex gap-2">
                <button type="submit" class="btn-gradient text-xs cursor-pointer px-3 py-1.5">Kirim Balasan</button>
                <button type="button" @click="replying = false" class="text-xs text-gray-500 hover:text-gray-300 cursor-pointer">Batal</button>
            </div>
        </form>
    </div>
    @endif
    @endauth

    {{-- Nested replies --}}
    @if($comment->replies && $comment->replies->count() > 0)
        @foreach($comment->replies as $reply)
            @include('posts._comment', ['comment' => $reply, 'post' => $post, 'depth' => $depth + 1])
        @endforeach
    @endif
</div>
