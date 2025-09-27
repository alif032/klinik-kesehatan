@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Layanan</h1>

<form action="{{ route('admin.services.store') }}" method="POST" class="space-y-2">
    @csrf
    <div>
        <label>Nama Layanan:</label>
        <input type="text" name="name" class="border p-1 w-full" required>
    </div>
    <div>
        <label>Harga:</label>
        <input type="number" name="price" class="border p-1 w-full" required>
    </div>
    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection
