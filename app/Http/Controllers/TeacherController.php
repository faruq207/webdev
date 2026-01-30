<?php

namespace App\Http\Controllers\Admin; // ← HARUS ganti dari App\Http\Controllers

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {$search = $request->search;

    $teachers = Teacher::with('subject')
        ->when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        })
        ->get();

    return view('admin.teacher.index', compact('teachers'));
   }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'subject'   => 'required|string|max:255',
            'email'     => 'nullable|email',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string|max:255',
        ]);

        $teacher = Teacher::create([
            'name'         => $validated['name'],
            'subject_name' => $validated['subject'],
            'email'        => $validated['email'] ?? null,
            'phone'        => $validated['phone'] ?? null,
            'address'      => $validated['address'] ?? null,
        ]);

        return response()->json($teacher);
    }
}
