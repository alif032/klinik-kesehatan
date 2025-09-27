@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 py-10 px-6">
    <div class="max-w-7xl mx-auto space-y-10">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <h1 class="text-3xl font-extrabold text-green-700 flex items-center gap-2 drop-shadow-sm">
                <i class="fa-solid fa-house-user"></i> User Dashboard
            </h1>
            <a href="{{ route('user.appointments.create') }}" 
               class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-lg transform hover:scale-105 transition duration-300 flex items-center gap-2">
                <i class="fa-solid fa-calendar-plus"></i> Buat Janji Temu
            </a>
        </div>

        <!-- Flash Message -->
        @if(session('success'))
            <div class="p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded-xl shadow-md flex items-center gap-2 animate-fade-in">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1">
                <h2 class="text-lg font-semibold text-gray-600">Total Janji Temu</h2>
                <p class="text-4xl font-extrabold text-green-600 mt-2">{{ $appointments->count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1">
                <h2 class="text-lg font-semibold text-gray-600">Menunggu</h2>
                <p class="text-4xl font-extrabold text-yellow-500 mt-2">
                    {{ $appointments->where('status','pending')->count() }}
                </p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1">
                <h2 class="text-lg font-semibold text-gray-600">Disetujui</h2>
                <p class="text-4xl font-extrabold text-green-500 mt-2">
                    {{ $appointments->where('status','approved')->count() }}
                </p>
            </div>
        </div>

        <!-- Daftar Janji Temu -->
        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-green-100">
            <div class="bg-green-600 px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check"></i> Daftar Janji Temu
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-green-100">
                        <tr>
                            <th class="px-4 py-3 border-b border-green-200 text-left text-gray-700">👨‍⚕️ Dokter</th>
                            <th class="px-4 py-3 border-b border-green-200 text-left text-gray-700">💊 Keluhan</th>
                            <th class="px-4 py-3 border-b border-green-200 text-left text-gray-700">🕒 Waktu</th>
                            <th class="px-4 py-3 border-b border-green-200 text-left text-gray-700">📌 Status</th>
                        </tr>
                    </thead>
                                    <tbody>
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-green-50 transition">
                            <td class="px-4 py-3 border-b">{{ $appointment->doctor->name }}</td>
                            
                            <!-- Ganti service->name jadi complaint -->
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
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
    // Animasi Fade-in untuk flash message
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
