@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 py-10 px-6">
    <div class="max-w-6xl mx-auto">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10 gap-4">
            <h1 class="text-3xl font-extrabold text-green-700 drop-shadow-sm flex items-center gap-2">
                🌿 Admin Dashboard
            </h1>
            <span class="px-4 py-2 bg-green-600 text-white rounded-xl shadow-md text-sm">
                Selamat datang, {{ Auth::user()->name }}
            </span>
        </div>

        <!-- Grid Menu -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <!-- Card Dokter -->
            <a href="{{ route('admin.doctors.index') }}" 
               class="group relative overflow-hidden rounded-2xl shadow-lg bg-white p-6 border border-green-100 hover:border-green-300 transition-all duration-300">
                <div class="absolute inset-0 bg-gradient-to-br from-green-200 to-green-500 opacity-0 group-hover:opacity-20 transition duration-500"></div>
                <div class="flex items-center space-x-4">
                    <div class="bg-green-100 text-green-600 p-4 rounded-xl shadow">
                        <i class="fa-solid fa-user-doctor text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-700 group-hover:text-green-700 transition">
                            Kelola Dokter
                        </h2>
                        <p class="text-gray-500 text-sm">Tambah, edit, dan hapus data dokter.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Flash Message -->
        @if(session('success'))
            <div class="p-4 mb-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded-xl shadow-md animate-fade-in">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- Daftar Janji Temu -->
        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-green-100">
            <div class="bg-green-600 px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check"></i> Daftar Janji Temu Pasien
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-green-100">
                        <tr>
                            <th class="px-4 py-3 border-b text-left">👤 Pasien</th>
                            <th class="px-4 py-3 border-b text-left">👨‍⚕️ Dokter</th>
                            <th class="px-4 py-3 border-b text-left">📝 Keluhan</th>
                            <th class="px-4 py-3 border-b text-left">🕒 Waktu</th>
                            <th class="px-4 py-3 border-b text-left">📌 Status</th>
                            <th class="px-4 py-3 border-b text-center">⚡ Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appointment)
                            <tr class="hover:bg-green-50 transition">
                                <td class="px-4 py-3 border-b">{{ $appointment->user->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 border-b">{{ $appointment->doctor->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 border-b">{{ $appointment->complaint }}</td>
                                <td class="px-4 py-3 border-b">
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('d M Y, H:i') }}
                                </td>
                                <td class="px-4 py-3 border-b">
                                    @if($appointment->status === 'pending')
                                        <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700 font-medium">Menunggu</span>
                                    @elseif($appointment->status === 'approved')
                                        <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700 font-medium">Disetujui</span>
                                    @else
                                        <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-700 font-medium">Dibatalkan</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 border-b text-center space-x-2">
                                    @if($appointment->status === 'pending')
                                        <!-- Tombol Terima -->
                                        <form action="{{ route('admin.appointments.status', $appointment->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg shadow">
                                                ✔ Terima
                                            </button>
                                        </form>
                                        <!-- Tombol Tolak -->
                                        <form action="{{ route('admin.appointments.status', $appointment->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow">
                                                ✖ Tolak
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-sm">Tidak ada aksi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada janji temu
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome + Animasi -->
<script src="https://kit.fontawesome.com/42e4186d3f.js" crossorigin="anonymous"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const flash = document.querySelector('.animate-fade-in');
        if(flash){
            flash.style.opacity = 0;
            setTimeout(() => {
                flash.style.transition = "opacity 1s";
                flash.style.opacity = 1;
            }, 200);
        }
    });
</script>
@endsection
