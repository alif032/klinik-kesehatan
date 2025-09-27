<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-green-100 min-h-screen font-sans">

    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-green-600 to-green-500 shadow-lg p-4 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-10 w-10 rounded-full shadow-md">
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" 
               class="font-bold text-lg text-white">Dashboard</a>
        </div>
        <div class="flex items-center space-x-4">
            <span class="text-white font-medium">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" 
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded-md shadow transition">
                    Keluar
                </button>
            </form>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container mx-auto mt-8 px-4">
        @yield('content')
    </div>
</body>
</html>