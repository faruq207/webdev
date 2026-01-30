<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // <- tambahkan ini
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::all();
        return view('admin.subject.index', compact('subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string|max:500',
            'teacher_name' => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:255',
        ]);

        $subject = Subject::create($validated);

        return response()->json($subject);
    }
}
