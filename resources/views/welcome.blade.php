<x-guest-layout>
    <!-- Navbar -->
    <header id="navbar"
        class="w-full bg-gradient-to-r from-teal-600/80 to-teal-800/80 backdrop-blur-md shadow-lg fixed top-0 left-0 z-50 transition-all duration-500">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-8 py-4">

            {{-- Logo --}}
            <a href="/" class="flex items-center space-x-3">
                <img src="{{ asset('img/logo.png') }}" alt="MEDIHUB Logo"
                    class="h-16 w-auto transform hover:scale-125 hover:rotate-6 transition duration-500 ease-in-out">
                <span
                    class="text-white text-3xl font-bold tracking-wide hover:text-yellow-300 transition-colors duration-300">
                    Klinik Kesehatan
                </span>
            </a>

            {{-- Navigasi Desktop --}}
<nav class="hidden lg:flex space-x-8 items-center text-base font-semibold">
    @foreach (['BERANDA' => '#home', 'TENTANG' => '#about', 'LOGIN' => route('login'), ] as $label => $link)
        <a href="{{ $link }}"
           class="relative text-white group py-2 px-3 rounded-md transition-all duration-300 ease-in-out">
            <span class="relative z-10 group-hover:text-yellow-300 transition-colors duration-300">{{ $label }}</span>
            <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-yellow-300 group-hover:w-full transition-all duration-500 ease-in-out"></span>
        </a>
    @endforeach
</nav>

{{-- Navigasi Mobile --}}
<div id="mobile-menu" class="hidden lg:hidden flex flex-col items-center bg-teal-800 text-white py-6 space-y-4">
    <a href="#home" class="hover:text-yellow-300 transition duration-300">BERANDA</a>
    <a href="#about" class="hover:text-yellow-300 transition duration-300">TENTANG</a>
    <a href="{{ route('login') }}" class="hover:text-yellow-300 transition duration-300">LOGIN</a>
</div>


            {{-- Hamburger Mobile --}}
            <button id="menu-btn" class="lg:hidden text-white text-3xl focus:outline-none">☰</button>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu"
            class="hidden lg:hidden flex flex-col items-center bg-teal-800 text-white py-6 space-y-4">
            <a href="#home" class="hover:text-yellow-300 transition duration-300">HOME</a>
            <a href="#about" class="hover:text-yellow-300 transition duration-300">PAGES</a>
            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Login</a>
        </div>
    </header>

    {{-- Script interaksi --}}
    <script>
        // Hamburger toggle
        document.getElementById('menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('bg-teal-900/90', 'shadow-2xl');
            } else {
                navbar.classList.remove('bg-teal-900/90', 'shadow-2xl');
            }
        });
    </script>

    <!-- Hero Section -->
    <section id="home" class="relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <!-- Background Image -->
            <img src="{{ asset('img/bghome.png') }}" alt="Background"
                class="w-full h-full object-cover animate-slow-zoom">

            <!-- Animated Gradient Overlay -->
            <div
                class="absolute inset-0 bg-gradient-to-r from-teal-600/40 via-purple-700/30 to-pink-600/40 animate-gradient-move mix-blend-overlay">
            </div>

            <!-- Glow Circles -->
            <div
                class="absolute top-20 left-20 w-72 h-72 bg-teal-400 rounded-full filter blur-3xl opacity-30 animate-pulse">
            </div>
            <div
                class="absolute bottom-20 right-20 w-96 h-96 bg-pink-500 rounded-full filter blur-3xl opacity-20 animate-bounce-slow">
            </div>

            <!-- Extra Layer for Dim Effect -->
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
        </div>

        <!-- Animations -->
        <style>
            @keyframes slow-zoom {
                0% {
                    transform: scale(1);
                }

                100% {
                    transform: scale(1.1);
                }
            }

            .animate-slow-zoom {
                animation: slow-zoom 20s ease-in-out infinite alternate;
            }

            @keyframes gradient-move {
                0% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }

                100% {
                    background-position: 0% 50%;
                }
            }

            .animate-gradient-move {
                background-size: 200% 200%;
                animation: gradient-move 15s ease infinite;
            }

            @keyframes bounce-slow {
                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-20px);
                }
            }

            .animate-bounce-slow {
                animation: bounce-slow 6s ease-in-out infinite;
            }
        </style>

        <!-- Hero Content -->
        <div class="relative min-h-screen flex items-center pt-24 pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-12 items-center">

                <!-- Text -->
                <div class="text-white">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight">
                        Klinik Sehat
                        <br class="hidden sm:inline">
                        <span class="text-teal-400">Selalu Ada untuk Anda</span>
                    </h1>
                    <p class="mt-6 max-w-md text-gray-300 text-sm italic font-light leading-relaxed">
                        Memberikan pelayanan kesehatan terbaik dengan tenaga medis Profesional
                    </p>
                    <a href="#about"
                        class="mt-10 inline-block border border-white text-white font-semibold px-8 py-3 uppercase text-sm tracking-widest hover:bg-white hover:text-gray-800 transition duration-300">
                        Tentang Klinik Mirjolif
                    </a>
                </div>

                <!-- Card -->
                <div class="text-center mt-12 bg-white p-10 rounded-2xl shadow-xl">
                    <h2
                        class="text-3xl font-bold bg-gradient-to-r from-teal-500 to-emerald-500 bg-clip-text text-transparent mb-4">
                        Mulai Perjalanan Sehat Anda
                    </h2>
                    <p class="text-gray-600 text-base font-light leading-relaxed mb-8">
                        Daftarkan diri Anda sekarang untuk mendapatkan layanan kesehatan terbaik,
                        konsultasi dengan dokter, dan informasi kesehatan terpercaya.
                    </p>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-500 to-emerald-500 text-white font-semibold px-8 py-4 rounded-full shadow-lg hover:scale-105 hover:shadow-xl transition-all duration-300 ease-in-out">
                        <span>Daftar Sekarang</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 md:py-24 bg-gradient-to-b from-white to-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Judul -->
            <h2 class="text-4xl font-extrabold text-center text-gray-800 mb-6">
                Tentang Klinik <span class="text-teal-500">Medihub</span>
            </h2>
            <p class="text-center text-gray-600 max-w-2xl mx-auto leading-relaxed mb-12">
                Kami hadir sebagai <span class="font-semibold text-gray-800">partner kesehatan terpercaya</span> untuk Anda
                dan keluarga.
                Dengan pelayanan ramah, fasilitas lengkap, serta dokter spesialis berpengalaman, Medihub siap mendukung
                kesehatan Anda setiap hari.
            </p>

            <!-- Grid -->
            <div class="grid md:grid-cols-2 gap-10 items-center">

                <!-- Kiri: Info Klinik -->
                <div class="space-y-6">
                    <h3 class="text-2xl font-bold text-gray-900">Mengapa Memilih Kami?</h3>
                    <ul class="space-y-4 text-gray-700">
                        <li class="flex items-start">
                            <span class="bg-teal-100 text-teal-600 rounded-full p-2 mr-3">
                                ✅
                            </span>
                            <span>Pelayanan kesehatan umum untuk segala usia</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-teal-100 text-teal-600 rounded-full p-2 mr-3">
                                ✅
                            </span>
                            <span>Laboratorium lengkap dengan teknologi modern</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-teal-100 text-teal-600 rounded-full p-2 mr-3">
                                ✅
                            </span>
                            <span>Ruang tunggu yang nyaman dan bersih</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-teal-100 text-teal-600 rounded-full p-2 mr-3">
                                ✅
                            </span>
                            <span>Dokter spesialis yang siap membantu Anda</span>
                        </li>
                    </ul>

                    <!-- Kontak -->
                    <div class="mt-8 space-y-4">
                        <p class="text-gray-700">
                            <strong>Alamat:</strong> Silakan kunjungi kami di lokasi berikut:
                        </p>
                        <div class="overflow-hidden rounded-lg shadow-md">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d834.063818735656!2d107.30982300912714!3d-6.330492878812766!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sid!4v1758904497155!5m2!1sen!2sid"
                                width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                        <p class="text-gray-700"><strong>Jam Operasional:</strong> 08.00 – 24.00 WIB</p>
                        <p class="text-gray-700"><strong>Telepon/WhatsApp:</strong>
                            <a href="https://wa.me/6281280032094?text=Halo%20saya%20ingin%20mendaftar%20atau%20konsultasi"
                                target="_blank" class="text-teal-600 hover:underline">0812-8003-2094</a>
                        </p>
                        <p class="text-gray-700"><strong>Email:</strong>
                            <a href="mailto:naufalmirzaaldilla@gmail.com"
                                class="text-teal-600 hover:underline">mirjolif@gmail.com</a>
                        </p>
                        <p class="text-gray-700"><strong>Instagram:</strong>
                            <a href="https://instagram.com/naufalm08" target="_blank"
                                class="text-teal-600 hover:underline">@naufalm08</a>
                        </p>
                    </div>
                </div>

                <!-- Kanan: Gambar -->
                <div class="hidden md:block">
                    <img src="{{ asset('img/tentang.png') }}" alt="Klinik Medihub"
                        class="rounded-xl shadow-lg w-full h-auto object-cover">
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>