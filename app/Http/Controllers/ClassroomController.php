<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classroom = \App\Models\Classroom::all();

        return view('classroom', ['title' => "Classroom",'classroom' => $classroom]);
    }
}
