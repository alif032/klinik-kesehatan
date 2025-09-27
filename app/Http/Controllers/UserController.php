<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        // Ambil janji temu berdasarkan relasi user yang sedang login
        $appointments = Auth::user()
            ->appointments()
            ->with(['doctor', 'service'])
            ->get();

        // Kirim data ke view
        return view('user.dashboard', compact('appointments'));
    }
}
