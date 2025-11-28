<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    // Menampilkan daftar subject
    public function index()
    {
        $subjects = Subject::all();
        return view('admin.subject.index', compact('subjects'));
    }

    // Menyimpan data subject via AJAX
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string|max:500',
            'teacher_name' => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:255',
        ]);

        // Simpan ke database
        $subject = Subject::create($validated);

        // Return JSON untuk AJAX
        return response()->json($subject);
    }
}
