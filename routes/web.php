<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// GUEST ROUTES (Login, Register, Forgot Pass)
// ==========================================
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/process-login', [LoginController::class, 'process_login'])->name('process_login');
Route::get('/forgot-password', [LoginController::class, 'forgot_password'])->name('password.request');

Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.submit');

// ==========================================
// AUTHENTICATED ROUTES (Naka-login at Active)
// ==========================================
Route::middleware(['auth', 'active'])->group(function () {

    // 1. ADMIN DASHBOARD (Para sa Admin lang)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard')
        ->middleware('admin');

    // 2. USER DASHBOARD (Para sa lahat ng active users)
    Route::get('/user/dashboard', function () {
        $student = auth()->user()->student()->with('department')->first();

        return view('user.dashboard', compact('student'));
    })->name('user.dashboard');

    Route::prefix('student')
        ->name('student.')
        ->middleware('role:student')
        ->group(function () {
            Route::get('/dashboard', [StudentProfileController::class, 'dashboard'])->name('dashboard');
            Route::get('/profile', [StudentProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [StudentProfileController::class, 'update'])->name('profile.update');
            Route::put('/profile/password', [StudentProfileController::class, 'updatePassword'])->name('profile.password');
        });

    // 3. ADMIN MANAGEMENT ROUTES (Prefix 'admin')
    Route::prefix('admin')->middleware(['admin'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::view('/charts', 'admin.management.chart')->name('admin.charts');
        Route::view('/tables', 'admin.management.tables')->name('admin.tables');

        // STUDENT MANAGEMENT ROUTES
        Route::resource('students', StudentController::class)->except('show');

        // DEPARTMENT MANAGEMENT ROUTES
        Route::resource('departments', DepartmentController::class);
    });

    // 4. LOGOUT (Inilipat sa loob ng auth group)
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
