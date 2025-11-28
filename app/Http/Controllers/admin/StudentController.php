<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Menampilkan halaman student
    public function index()
    {
        $students = Student::with('classroom')->get();
        return view('admin.student.index', compact('students'));
    }

    // Menyimpan data student via AJAX
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'address'      => 'nullable|string|max:255',
            'gender'       => 'nullable|string|max:20',
            'birthday'     => 'nullable|date',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        // Simpan
        $student = Student::create($validated);

        // Kembalikan JSON untuk Ajax
        return response()->json($student);
    }
}
