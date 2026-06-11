<x-guest-layout>
    <h2 class="text-xl font-bold text-gray-100 mb-1">Buat Akun Baru</h2>
    <p class="text-sm text-gray-500 mb-6">Bergabunglah dengan komunitas BlogKu</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap</label>
            <input id="name" type="text" name="name" class="dark-input w-full px-4 py-3" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
            <input id="email" type="email" name="email" class="dark-input w-full px-4 py-3" value="{{ old('email') }}" required autocomplete="username" placeholder="email@contoh.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
            <input id="password" type="password" name="password" class="dark-input w-full px-4 py-3" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="dark-input w-full px-4 py-3" required autocomplete="new-password" placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="btn-gradient w-full justify-center text-center cursor-pointer">
            Daftar Sekarang
        </button>

        <p class="text-center text-sm text-gray-500">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-medium transition-colors">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
