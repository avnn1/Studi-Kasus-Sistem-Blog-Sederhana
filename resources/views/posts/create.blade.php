<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold gradient-text">Tulis Artikel Baru</h2>
        <p class="text-gray-500 text-sm mt-1">Bagikan ide dan pemikiran Anda kepada dunia</p>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-card p-8 animate-fade-in-up">
                <form method="POST" action="{{ route('posts.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300 mb-2">Judul Artikel</label>
                        <input id="title" name="title" type="text" class="dark-input w-full px-4 py-3" placeholder="Masukkan judul yang menarik..." value="{{ old('title') }}" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-300 mb-2">Isi Artikel</label>
                        <textarea id="content" name="content" rows="12" class="dark-input w-full px-4 py-3 text-sm" placeholder="Tulis konten artikel Anda di sini..." required>{{ old('content') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('content')" />
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit" class="btn-gradient cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Publikasikan
                        </button>
                        <a href="{{ route('posts.index') }}" class="text-sm text-gray-500 hover:text-gray-300 transition-colors">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
