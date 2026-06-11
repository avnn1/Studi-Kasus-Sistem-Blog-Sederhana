<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold gradient-text">Tambah Karyawan Baru</h2>
        <p class="text-gray-500 text-sm mt-1">Daftarkan akun karyawan penulis baru</p>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-card p-8 animate-fade-in-up">
                <form method="POST" action="{{ route('admin.karyawan.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap</label>
                        <input id="name" name="name" type="text" class="dark-input w-full px-4 py-3" placeholder="Masukkan nama lengkap..." value="{{ old('name') }}" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email (Untuk Login)</label>
                        <input id="email" name="email" type="email" class="dark-input w-full px-4 py-3" placeholder="nama@perusahaan.com" value="{{ old('email') }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                        <input id="password" name="password" type="password" class="dark-input w-full px-4 py-3" placeholder="Minimal 8 karakter" required />
                        <x-input-error class="mt-2" :messages="$errors->get('password')" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="dark-input w-full px-4 py-3" placeholder="Ulangi password di atas" required />
                        <x-input-error class="mt-2" :messages="$errors->get('password_confirmation')" />
                    </div>

                    <div class="flex items-center gap-4 pt-3">
                        <button type="submit" class="btn-gradient cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            Daftarkan Karyawan
                        </button>
                        <a href="{{ route('admin.karyawan.index') }}" class="text-sm text-gray-500 hover:text-gray-300 transition-colors">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
