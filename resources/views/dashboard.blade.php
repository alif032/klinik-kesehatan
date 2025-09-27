@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-4">User Dashboard</h1>

<a href="{{ route('user.appointments.create') }}" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">Buat Janji Temu</a>

<h2 class="text-xl font-bold mt-6 mb-2">Daftar Janji Temu</h2>
<table class="table-auto w-full border-collapse border border-gray-300">
    <tr class="bg-gray-200">
        <th class="border px-2 py-1">Dokter</th>
        <th class="border px-2 py-1">Layanan</th>
        <th class="border px-2 py-1">Waktu</th>
        <th class="border px-2 py-1">Status</th>
    </tr>
    @foreach(auth()->user()->appointments ?? [] as $appointment)
    <tr>
        <td class="border px-2 py-1">{{ $appointment->doctor?->name ?? '-' }}</td>
        <td class="border px-2 py-1">{{ $appointment->service?->name ?? '-' }}</td>
        <td class="border px-2 py-1">{{ $appointment->appointment_time }}</td>
        <td class="border px-2 py-1">{{ ucfirst($appointment->status) }}</td>
    </tr>
    @endforeach
</table>
@endsection
