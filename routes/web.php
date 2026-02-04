<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;

// Redirect to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin & Staff Routes
    Route::middleware(['admin_or_staff'])->group(function () {
        // Users Management
        Route::resource('users', UserController::class);

        // Categories Management
        Route::resource('categories', CategoryController::class);

        // Equipment Management
        Route::resource('equipment', EquipmentController::class);

        // Loan Approval
        Route::get('/loans/pending', [LoanController::class, 'pending'])->name('loans.pending');
        Route::post('/loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
        Route::post('/loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');
        Route::post('/loans/{loan}/deliver', [LoanController::class, 'deliver'])->name('loans.deliver');

        // Return Monitoring
        Route::get('/returns/monitor', [ReturnController::class, 'monitor'])->name('returns.monitor');
        Route::get('/returns/{return}/receive', [ReturnController::class, 'receiveForm'])->name('returns.receive.form');
        Route::post('/returns/{return}/receive', [ReturnController::class, 'receive'])->name('returns.receive');

        // Reports
        Route::get('/reports/loans', [ReportController::class, 'loans'])->name('reports.loans');
        Route::post('/reports/loans/export', [ReportController::class, 'loansExport'])->name('reports.loans.export');
        Route::get('/reports/equipment', [ReportController::class, 'equipment'])->name('reports.equipment');

        // Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity.logs');
    });

    // User Routes
    Route::middleware(['user_or_staff'])->group(function () {
        // Request Loan
        Route::get('/loans/request', [LoanController::class, 'request'])->name('loans.request');
        Route::post('/loans/request', [LoanController::class, 'store'])->name('loans.store');

        // My Loans
        Route::get('/loans/my-loans', [LoanController::class, 'myLoans'])->name('loans.myloans');
        Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

        // Return Equipment
        Route::get('/returns/return', [ReturnController::class, 'returnForm'])->name('returns.return');
        Route::post('/returns/return', [ReturnController::class, 'store'])->name('returns.store');
    });

    // Equipment List (All authenticated users)
    Route::get('/equipment-list', [EquipmentController::class, 'publicList'])->name('equipment.list');
});

