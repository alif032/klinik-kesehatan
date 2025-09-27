@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')
<h1 class="text-xl font-bold mb-4">Edit Dokter</h1>
<form action="{{ route('admin.doctors.update', $doctor->id) }}" method="POST" class="space-y-2">
    @csrf
    @method('PUT')

    <div>
        <label>Nama:</label>
        <input type="text" name="name" value="{{ old('name', $doctor->name) }}" 
               class="border p-1 w-full" required>
    </div>
    <div>
        <label>Spesialisasi:</label>
        <input type="text" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" 
               class="border p-1 w-full" required>
    </div>

    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
