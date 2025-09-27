@extends('layouts.app')

@section('title', 'Buat Janji Temu')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-6">

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi error umum --}}
    @if($errors->any())
        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg">
            ⚠️ Terjadi kesalahan, periksa kembali input Anda.
        </div>
    @endif

    <h1 class="text-2xl font-bold mb-6 text-green-700">🩺 Buat Janji Temu</h1>

    <form action="{{ route('user.appointments.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Pilih Dokter -->
        <div>
            <label class="block font-semibold mb-1">Pilih Dokter:</label>
            <select name="doctor_id" class="border p-2 w-full rounded-lg" required>
                <option value="">-- Pilih Dokter --</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                        {{ $doctor->name }} ({{ $doctor->specialization }})
                    </option>
                @endforeach
            </select>
            @error('doctor_id')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Keluhan -->
        <div>
            <label class="block font-semibold mb-1">Keluhan:</label>
            <textarea name="complaint" rows="3" class="border p-2 w-full rounded-lg" placeholder="Tulis keluhan Anda..." required>{{ old('complaint') }}</textarea>
            @error('complaint')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Waktu Janji -->
        <div>
            <label class="block font-semibold mb-1">Waktu Janji Temu:</label>
            <input type="datetime-local" name="appointment_time" class="border p-2 w-full rounded-lg" value="{{ old('appointment_time') }}" required>
            @error('appointment_time')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
            Buat Janji Temu
        </button>
    </form>
</div>
@endsection
