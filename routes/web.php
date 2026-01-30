<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Admin\ClassroomController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\SubjectController;

// Halaman Utama
Route::get('/', fn() => view('welcome'));

// Home
Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home.index');

// Profil
Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

// Kontak
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');

// ===========================
// AUTH ROUTES
// ===========================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===========================
// ADMIN ROUTES
// ===========================
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Student
    Route::get('/student', [StudentController::class, 'index'])->name('student.index');
    Route::post('/student', [StudentController::class, 'store'])->name('student.store');

    // Guardian
    Route::get('/guardian', [GuardianController::class, 'index'])->name('guardian.index');
    Route::post('/guardian', [GuardianController::class, 'store'])->name('guardian.store');

    // Classroom
    Route::get('/classrooms', [ClassroomController::class, 'index'])->name('classrooms.index');
    Route::post('/classrooms', [ClassroomController::class, 'store'])->name('classrooms.store');
    Route::delete('/classrooms/{id}', [ClassroomController::class, 'destroy'])->name('classrooms.destroy');

    // Teacher
    Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher.index');
    Route::post('/teacher', [TeacherController::class, 'store'])->name('teacher.store');

    // Subject
    Route::get('/subject', [SubjectController::class, 'index'])->name('subject.index');
    Route::post('/subject', [SubjectController::class, 'store'])->name('subject.store');
});