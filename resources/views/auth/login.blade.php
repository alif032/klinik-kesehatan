<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-teal-700 to-emerald-500">
        <div class="w-full max-w-md bg-white/95 backdrop-blur-md rounded-2xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-center text-teal-600 mb-6">Masuk Akun</h1>

            <!-- Status Session -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Alamat Email -->
                <div>
                    <x-input-label for="email" :value="('Alamat Email')" />
                    <x-text-input id="email" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-teal-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Kata Sandi -->
                <div>
                    <x-input-label for="password" :value="('Kata Sandi')" />
                    <x-text-input id="password" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-teal-500" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Ingat Saya -->
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500" name="remember">
                    <label for="remember_me" class="ml-2 text-sm text-gray-700">{{ __('Ingat saya') }}</label>
                </div>

                <!-- Aksi -->
                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a class="text-sm text-teal-600 hover:underline" href="{{ route('password.request') }}">
                            {{ __('Lupa kata sandi?') }}
                        </a>
                    @endif

                    <button type="submit" class="px-5 py-2 bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-600 hover:to-emerald-600 text-white font-semibold rounded-lg shadow-md transition">
                        {{ __('Masuk') }}
                    </button>
                </div>
            </form>

            <!-- Link ke Registrasi -->
            <p class="mt-6 text-center text-sm text-gray-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-teal-600 font-semibold hover:underline">Daftar Sekarang</a>
            </p>
        </div>
    </div>
</x-guest-layout>