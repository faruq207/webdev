<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classroom;

class AdminStudentController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $students = Student::with('classroom')->get();

        return view('admin.student.index', compact('students'));
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        $classrooms = Classroom::all();

        return view('admin.student.create', compact('classrooms'));
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'alamat'       => 'required|string|max:255',
            'gender'       => 'required|string|max:10',
            'birthday'     => 'required|date',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
                         ->with('success', 'Student berhasil ditambahkan!');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classrooms = Classroom::all();

        return view('admin.student.edit', compact('student', 'classrooms'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'alamat'       => 'required|string|max:255',
            'gender'       => 'required|string|max:10',
            'birthday'     => 'required|date',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        $student = Student::findOrFail($id);
        $student->update($validated);

        return redirect()->route('students.index')
                         ->with('success', 'Student berhasil diupdate!');
    }

    // =========================
    // DESTROY
    // =========================
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student berhasil dihapus!');
    }
}
