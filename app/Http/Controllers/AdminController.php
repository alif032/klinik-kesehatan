<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Tampilkan dashboard admin dengan daftar janji temu
     */
    public function index()
    {
        // Pastikan hanya admin yang bisa akses
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Ambil semua janji temu beserta relasinya (user & doctor)
        $appointments = Appointment::with(['user', 'doctor'])->get();

        return view('admin.dashboard', compact('appointments'));
    }

    /**
     * Update status janji temu (Terima / Tolak)
     */
    public function updateAppointmentStatus(Request $request, Appointment $appointment)
    {
        // Pastikan admin yang melakukan update
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|in:approved,cancelled',
        ]);

        // Update status
        $appointment->status = $request->status;
        $appointment->save();

        $userName = $appointment->user ? $appointment->user->name : 'Pasien';

        return redirect()->route('admin.dashboard')
                         ->with('success', "Status janji temu untuk {$userName} berhasil diubah.");
    }
}
