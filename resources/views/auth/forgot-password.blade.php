<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-teal-700 to-emerald-500">
        <div class="w-full max-w-md bg-white/95 backdrop-blur-md rounded-2xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-center text-teal-600 mb-6">Atur Ulang Kata Sandi</h1>

            <p class="mb-6 text-sm text-gray-600 text-center">
                Lupa kata sandi Anda? Tidak masalah. Masukkan alamat email Anda dan kami akan mengirimkan tautan
                untuk mengatur ulang kata sandi melalui email.
            </p>

            <!-- Status Session -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <!-- Alamat Email -->
                <div>
                    <x-input-label for="email" :value="('Alamat Email')" />
                    <x-text-input id="email" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-teal-500" type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Tombol Kirim -->
                <div class="flex items-center justify-end mt-6">
                    <button type="submit" class="px-5 py-2 bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-600 hover:to-emerald-600 text-white font-semibold rounded-lg shadow-md transition">
                        {{ __('Kirim Tautan Reset') }}
                    </button>
                </div>
            </form>

            <!-- Link kembali ke login -->
            <p class="mt-6 text-center text-sm text-gray-600">
                Ingat kata sandi Anda?
                <a href="{{ route('login') }}" class="text-teal-600 font-semibold hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</x-guest-layout>