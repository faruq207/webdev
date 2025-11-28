<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guardian;

class GuardianController extends Controller
{
    // Menampilkan halaman daftar guardian
    public function index()
    {
        $guardians = Guardian::all();
        return view('admin.guardian.index', compact('guardians'));
    }

    // Menyimpan guardian baru via AJAX
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'job'   => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        // Simpan data
        $guardian = Guardian::create($validated);

        // Kembalikan response JSON untuk AJAX
        return response()->json($guardian);
    }
}
