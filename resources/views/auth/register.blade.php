<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-teal-700 to-emerald-500">
        <div class="w-full max-w-md bg-white/95 backdrop-blur-md rounded-2xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-center text-teal-600 mb-6">Daftar Akun</h1>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <x-input-label for="name" :value="('Nama Lengkap')" />
                    <x-text-input id="name" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-teal-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Alamat Email -->
                <div>
                    <x-input-label for="email" :value="('Alamat Email')" />
                    <x-text-input id="email" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-teal-500" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Kata Sandi -->
                <div>
                    <x-input-label for="password" :value="('Kata Sandi')" />
                    <x-text-input id="password" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-teal-500" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div>
                    <x-input-label for="password_confirmation" :value="('Konfirmasi Kata Sandi')" />
                    <x-text-input id="password_confirmation" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-teal-500" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Aksi -->
                <div class="flex items-center justify-between mt-6">
                    <a href="{{ route('login') }}" class="text-sm text-teal-600 hover:underline">
                        {{ __('Sudah punya akun? Masuk') }}
                    </a>
                    <button type="submit" class="px-5 py-2 bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-600 hover:to-emerald-600 text-white font-semibold rounded-lg shadow-md transition">
                        {{ __('Daftar') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>