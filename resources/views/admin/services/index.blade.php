@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
<h1 class="text-xl font-bold mb-4">Daftar Layanan</h1>

<div class="mb-4 flex justify-between">
    <a href="{{ route('admin.services.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">Tambah Layanan</a>
    <div>
        <a href="{{ route('admin.doctors.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Kelola Dokter</a>
    </div>
</div>

<table class="table-auto mt-2 w-full border-collapse border border-gray-300">
    <tr class="bg-gray-200">
        <th class="border px-2 py-1">Nama</th>
        <th class="border px-2 py-1">Harga</th>
        <th class="border px-2 py-1">Aksi</th>
    </tr>
    @foreach($services as $service)
    <tr>
        <td class="border px-2 py-1">{{ $service->name }}</td>
        <td class="border px-2 py-1">Rp{{ $service->price }}</td>
        <td class="border px-2 py-1 flex space-x-2">
            <a href="{{ route('admin.services.edit', $service->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
