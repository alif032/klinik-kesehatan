<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Admin: lihat semua appointment
     */
    public function index()
    {
        // Hanya admin yang bisa akses
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $appointments = Appointment::with(['user', 'doctor'])->get();
        return view('admin.appointments.index', compact('appointments'));
    }

    /**
     * User: form buat janji temu
     */
    public function create()
    {
        $doctors = Doctor::all();
        return view('user.appointments.create', compact('doctors'));
    }

    /**
     * User: simpan janji temu
     */
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'complaint' => 'required|string|max:1000',
            'appointment_time' => 'required|date|after:now',
        ]);

        Appointment::create([
            'user_id' => Auth::id(),
            'doctor_id' => $request->doctor_id,
            'complaint' => $request->complaint,
            'appointment_time' => $request->appointment_time,
            'status' => 'pending',
        ]);

        return redirect()->route('user.dashboard')->with('success', '✅ Janji temu berhasil dibuat.');
    }

    /**
     * Lihat detail janji temu
     */
    public function show(Appointment $appointment)
    {
        $appointment->load(['user', 'doctor']);

        if (Auth::user()->role === 'admin') {
            return view('admin.appointments.show', compact('appointment'));
        }

        if ($appointment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('user.appointments.show', compact('appointment'));
    }

    /**
     * Edit janji temu (admin)
     */
    public function edit(Appointment $appointment)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $appointment->load(['doctor']);
        $doctors = Doctor::all();

        return view('admin.appointments.edit', compact('appointment', 'doctors'));
    }

    /**
     * Update janji temu
     */
    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'complaint' => 'required|string|max:1000',
            'appointment_time' => 'required|date|after:now',
            'status' => 'required|in:pending,approved,cancelled',
        ]);

        $appointment->update([
            'doctor_id' => $request->doctor_id,
            'complaint' => $request->complaint,
            'appointment_time' => $request->appointment_time,
            'status' => $request->status,
        ]);

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', '✅ Janji temu berhasil diperbarui.');
        }

        if ($appointment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return redirect()->route('user.dashboard')->with('success', '✅ Janji temu berhasil diperbarui.');
    }

    /**
     * Hapus janji temu
     */
    public function destroy(Appointment $appointment)
    {
        if (Auth::user()->role !== 'admin' && $appointment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $appointment->delete();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', '🗑️ Janji temu berhasil dihapus.');
        }

        return redirect()->route('user.dashboard')->with('success', '🗑️ Janji temu berhasil dihapus.');
    }
}
