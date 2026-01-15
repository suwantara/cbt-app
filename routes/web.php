<?php

/**
 * ============================================================================
 * ROUTES: WEB ROUTES
 * ============================================================================
 *
 * File ini berisi semua route untuk aplikasi E-Learning.
 *
 * STRUKTUR ROUTING:
 * 1. Public Routes - Halaman yang bisa diakses tanpa login
 * 2. Auth Routes - Route untuk login/register/logout
 * 3. Authenticated Routes - Route yang membutuhkan login
 * ============================================================================
 */

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ActivityController;
use Illuminate\Support\Facades\Route;

// =============================================================================
// 1. PUBLIC ROUTES
// =============================================================================
// Route yang bisa diakses tanpa login

Route::get('/', function () {
    return view('welcome');
})->name('home');

// =============================================================================
// 2. AUTHENTICATION ROUTES
// =============================================================================
// Route untuk login, register, dan logout

// Guest only (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated only (sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =============================================================================
// 3. AUTHENTICATED ROUTES
// =============================================================================
// Route yang membutuhkan login

Route::middleware('auth')->group(function () {

    // -------------------------------------------------------------------------
    // DASHBOARD
    // -------------------------------------------------------------------------
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // -------------------------------------------------------------------------
    // CLASSROOM (KELAS)
    // -------------------------------------------------------------------------
    Route::resource('classrooms', ClassroomController::class);

    // -------------------------------------------------------------------------
    // MATERIALS (MATERI)
    // -------------------------------------------------------------------------
    // Nested resource: /classrooms/{classroom}/materials
    Route::resource('classrooms.materials', MaterialController::class);
    Route::get('/classrooms/{classroom}/materials/{material}/download', [MaterialController::class, 'download'])
        ->name('classrooms.materials.download');

    // -------------------------------------------------------------------------
    // STUDENT ENROLLMENT
    // -------------------------------------------------------------------------
    Route::get('/student/browse', [StudentController::class, 'browseClasses'])->name('student.browse');
    Route::get('/student/my-classes', [StudentController::class, 'myClasses'])->name('student.my-classes');
    Route::post('/student/enroll-by-code', [StudentController::class, 'enrollByCode'])->name('student.enroll-by-code');
    Route::post('/classrooms/{classroom}/enroll', [StudentController::class, 'enroll'])->name('classrooms.enroll');
    Route::delete('/classrooms/{classroom}/unenroll', [StudentController::class, 'unenroll'])->name('classrooms.unenroll');

    // -------------------------------------------------------------------------
    // LEARNING ACTIVITIES
    // -------------------------------------------------------------------------
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('/activities/my', [ActivityController::class, 'myActivities'])->name('activities.my');
    Route::get('/activities/classroom/{classroom}', [ActivityController::class, 'classroomSummary'])->name('activities.classroom');
    Route::post('/materials/{material}/track', [ActivityController::class, 'track'])->name('materials.track');
    Route::patch('/activities/{activity}/duration', [ActivityController::class, 'updateDuration'])->name('activities.update-duration');
    Route::patch('/activities/{activity}/complete', [ActivityController::class, 'complete'])->name('activities.complete');

});
