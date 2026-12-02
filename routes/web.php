<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\UserController;

// =====================================================================
// ROUTE PUBLIK (Bisa diakses tanpa login)
// =====================================================================
Route::get('/', function () {
    $courses = \App\Models\Course::all(); 
    return view('home', compact('courses'));
})->name('home');

// Registrasi Publik (Visitor)
Route::get('/daftar-kursus', [PublicRegistrationController::class, 'create'])->name('public.register');
Route::post('/daftar-kursus', [PublicRegistrationController::class, 'store'])->name('public.register.store');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================================================================
// ROUTE TERPROTEKSI (Wajib Login)
// =====================================================================
Route::middleware('auth')->group(function () {
    
    // Dashboard & Profil
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update'); // <-- Route Update Profil
    
    // CRUD Kursus (Operator bisa Create/Edit, Admin bisa Hapus)
    Route::resource('courses', CourseController::class)->except(['destroy']);
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->middleware('role:admin')->name('courses.destroy');

    // Enrollment (Pendaftaran oleh Admin/Operator)
    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);

    // Khusus Admin (Kelola Akun)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});