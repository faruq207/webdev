<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    // Menampilkan halaman daftar guru
    public function index()
    {
        // Load relasi subject agar tidak N+1
        $teachers = Teacher::with('subject')->get();

        return view('admin.teacher.index', compact('teachers'));
    }

    // Menyimpan data guru via AJAX
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'subject'   => 'required|string|max:255', // ← karena input form pakai "subject"
            'email'     => 'nullable|email',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string|max:255',
        ]);

        /**
         * Catatan:
         * Blade kamu memakai input "subject" (string), BUKAN subject_id (foreign key).
         * Jadi kita simpan teacher.subject_name langsung, tanpa relasi.
         * 
         * Atau... kalau kamu mau relasi subject_id beneran,
         * tinggal bilang nanti aku sesuaikan model & form.
         */

        // Simpan guru
        $teacher = Teacher::create([
            'name'         => $validated['name'],
            'subject_name' => $validated['subject'], // ← Simpan nama subject
            'email'        => $validated['email'] ?? null,
            'phone'        => $validated['phone'] ?? null,
            'address'      => $validated['address'] ?? null,
        ]);

        // Balikkan JSON untuk AJAX
        return response()->json($teacher);
    }
}
