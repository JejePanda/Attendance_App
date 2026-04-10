<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FaceController;
use App\Http\Controllers\AuthController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================
// 🔓 PUBLIC ROUTES
// ==========================

Route::get('/', function () {
    return view('welcome');
});

    // ==========================
    // AUTH
    // ==========================
    Route::get('/login', [AuthController::class, 'loginForm']);
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::get('/register', [AuthController::class, 'registerForm']);
    Route::post('/register', [AuthController::class, 'register']);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================
// 🔐 AUTH ROUTES (WAJIB LOGIN)
// ==========================

Route::middleware(['auth'])->group(function () {

    // ==========================
    // 📊 DASHBOARD
    // ==========================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ==========================
    // 📋 ABSENSI
    // ==========================
    Route::get('/attendance', [AttendanceController::class, 'index'])
        ->name('attendance');

    Route::post('/attendance/checkin', [AttendanceController::class, 'checkin'])
        ->name('attendance.checkin');

    Route::get('/face', function () {
    return view('face.scan');
        })->middleware('auth');

    // ==========================
    // 👁️ FACE RECOGNITION
    // ==========================
    Route::post('/face/register', [FaceController::class, 'registerFace'])
        ->name('face.register');

    Route::post('/face/verify', [FaceController::class, 'verifyFace'])
        ->name('face.verify');

    // ==========================
    // PDF EXPORT
    // ==========================
        Route::get('/attendance/export', [AttendanceController::class, 'export'])
    ->name('attendance.export');

    

});


