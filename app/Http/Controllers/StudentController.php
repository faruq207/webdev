<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       // $students = [
         //   [
             //   'id' => 1,
             //   'name' => 'rengga',
             //   'grade' => '11 PPLG 2',
             //   'email' => 'rengg@gmail.com',
             //   'address' => 'Jl.permata',
          //  ],
            // [
             //   'id' => 2,
             //   'name' => 'dontol',
             //  'grade' => '11 PPLG 2',
             // 'email' => 'niss@gmail.com',
             //   'address' => 'Jl.megawon',
            //],
             //[
               // 'id' => 3,
               // 'name' => 'alip',
               // 'grade' => '11 PPLG 2',
               // 'email' => 'lip@gmail.com',
               // 'address' => 'Jl.kedung',
            //],
             //[
             //   'id' => 4,
             //   'name' => 'diva',
             //   'grade' => '11 PPLG 2',
             //   'email' => 'arya@gmail.com',
             //   'address' => 'Jl.dawe',
            //],
             //[
              //  'id' => 5,
              //  'name' => 'vino',
              //  'grade' => '11 PPLG 2',
              //  'email' => 'vin@gmail.com',
              //  'address' => 'Jl.dowo',
            //],
        //];

        $students = \App\Models\Student::all();

        return view('student', ['title' => "Student",'students' => $students]);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
