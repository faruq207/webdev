<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;


// Halaman Utama
Route::get('/', function () {
    return view('welcome');
});
Route::get('/home',[HomeController::class,'index'] );

Route::get('/profil', [ProfilController::class, 'index']);

Route::get('/kontak', [KontakController::class, 'index']);

Route::get('/student', [StudentController::class, 'index']);

Route::get('/guardian', [GuardianController::class, 'index']);

Route::get('/classroom', [ClassroomController::class, 'index']);

Route::get('/home',[TeacherController::class,'index'] );

Route::get('/subject', [SubjectController::class, 'index']);

Route::get('/guardian', [GuardianController::class, 'index'])->name('guardian.index');

Route::post('/guardian', [GuardianController::class, 'store'])->name('guardian.store');

Route::get('/student', [StudentController::class, 'index'])->name('student.index');

Route::post('/student', [StudentController::class, 'store'])->name('student.store');

Route::get('/subject', [SubjectController::class, 'index'])->name('subject.index');

Route::post('/subject', [SubjectController::class, 'store'])->name('subject.store');

Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher.index');

Route::post('/teacher', [TeacherController::class, 'store'])->name('teacher.store');

Route::get('/classroom', [ClassroomController::class, 'index'])->name('classroom.index');

Route::post('/classroom', [ClassroomController::class, 'store'])->name('classroom.store');





