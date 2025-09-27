@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')
<h1 class="text-xl font-bold mb-4">Edit Layanan</h1>

<form action="{{ route('admin.services.update', $service->id) }}" method="POST" class="space-y-2">
    @csrf
    @method('PUT')
    <div>
        <label>Nama Layanan:</label>
        <input type="text" name="name" class="border p-1 w-full" value="{{ $service->name }}" required>
    </div>
    <div>
        <label>Harga:</label>
        <input type="number" name="price" class="border p-1 w-full" value="{{ $service->price }}" required>
    </div>
    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
