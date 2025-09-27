@extends('layouts.app')

@section('title', 'Kelola Dokter')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8 space-y-6">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div 
            x-data="{ show: true }" 
            x-show="show" 
            x-init="setTimeout(() => show = false, 3000)"
            class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg shadow-md flex items-center space-x-2"
        >
            ✅ <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">👨‍⚕️ Daftar Dokter</h1>
        <a href="{{ route('admin.doctors.create') }}" 
           class="bg-gradient-to-r from-green-500 to-emerald-600 hover:opacity-90 text-white px-5 py-2.5 rounded-lg shadow-lg font-semibold transition">
            + Tambah Dokter
        </a>
    </div>

    {{-- Tabel Dokter --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gradient-to-r from-green-100 to-emerald-200">
                <tr>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-700">Nama</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-700">Spesialisasi</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-700 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($doctors as $doctor)
                    <tr class="hover:bg-green-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $doctor->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $doctor->specialization }}</td>
                        <td class="px-6 py-4 text-center flex justify-center space-x-3">
                            <a href="{{ route('admin.doctors.edit', $doctor->id) }}" 
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1.5 rounded-lg shadow transition">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('admin.doctors.destroy', $doctor->id) }}" method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus dokter ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg shadow transition">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-6 text-center text-gray-500 italic">
                            Belum ada data dokter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Alpine.js untuk animasi notifikasi --}}
<script src="//unpkg.com/alpinejs" defer></script>
@endsection
