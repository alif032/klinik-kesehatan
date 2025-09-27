@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Dokter</h1>
<form action="{{ route('admin.doctors.store') }}" method="POST" class="space-y-2">
    @csrf

    <div>
        <label for="name" class="block font-medium">Nama:</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" 
               class="border p-1 w-full" required>
        @error('name')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="specialization" class="block font-medium">Spesialisasi:</label>
        <input type="text" id="specialization" name="specialization" value="{{ old('specialization') }}" 
               class="border p-1 w-full" required>
        @error('specialization')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>
@endsection
