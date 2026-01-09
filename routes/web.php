<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceRecapController;
use App\Http\Controllers\ValidationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;

// Authentication Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Attendance Routes (for all authenticated users)
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('check-in');
        Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('check-out');
    });

    // Admin Only Routes
    Route::middleware(['role:admin'])->group(function () {
        
        // Employee Management
        Route::resource('employees', EmployeeController::class)->except(['create', 'edit']);

        // Attendance Recap
        Route::get('/attendance-recap', [AttendanceRecapController::class, 'index'])->name('attendance-recap.index');
        Route::post('/attendance-recap/{attendance}/update-status', [AttendanceRecapController::class, 'updateStatus'])->name('attendance-recap.update-status');

        // Validation
        Route::prefix('validation')->name('validation.')->group(function () {
            Route::get('/', [ValidationController::class, 'index'])->name('index');
            Route::post('/{attendance}', [ValidationController::class, 'validate'])->name('validate');
            Route::post('/{attendance}/reject', [ValidationController::class, 'reject'])->name('reject');
            Route::post('/bulk', [ValidationController::class, 'validateBulk'])->name('bulk');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::post('/generate', [ReportController::class, 'generate'])->name('generate');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::post('/', [SettingController::class, 'update'])->name('update');
            Route::post('/departments', [SettingController::class, 'storeDepartment'])->name('departments.store');
            Route::put('/departments/{department}', [SettingController::class, 'updateDepartment'])->name('departments.update');
            Route::delete('/departments/{department}', [SettingController::class, 'destroyDepartment'])->name('departments.destroy');
        });
    });
});