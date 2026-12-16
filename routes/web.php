<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserManagementController;
use App\Http\Middleware\EnsureDsscAccountIsEnabled;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Campus Engineer & Admin Dashboard
Route::middleware(EnsureDsscAccountIsEnabled::class)->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/access-status', function () {
        if (! session()->has('dssc_user')) {
            return response()->json(['code' => 'session_expired'], 401);
        }

        return response()->json(['status' => 'active']);
    })->name('dashboard.access-status');
    Route::post('/dashboard/sync', [DashboardController::class, 'syncState'])->name('dashboard.sync');
    Route::post('/dashboard/reset', [DashboardController::class, 'resetState'])->name('dashboard.reset');
    Route::post('/dashboard/users', [UserManagementController::class, 'store'])->name('dashboard.users.store');
    Route::put('/dashboard/users/{managedUser}', [UserManagementController::class, 'update'])->name('dashboard.users.update');
    Route::delete('/dashboard/users/{managedUser}', [UserManagementController::class, 'destroy'])->name('dashboard.users.destroy');
    Route::patch('/dashboard/users/{managedUser}/status', [UserManagementController::class, 'updateStatus'])
        ->name('dashboard.users.status');
});
