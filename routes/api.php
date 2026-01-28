<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes - Radio Inventory Monitoring System
|--------------------------------------------------------------------------
*/

// Public Routes - with rate limiting
Route::prefix('auth')->middleware(['throttle:5,1'])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected Routes - with auth, active user check, and activity logging
Route::middleware(['auth:sanctum', 'check.active', 'log.activity'])->group(function () {

    // Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Dashboard Routes (All authenticated users)
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index']);
        Route::get('/statistics', [DashboardController::class, 'statistics']);
    });

    // Equipment Routes (All authenticated users can view)
    Route::prefix('equipment')->group(function () {
        Route::get('/', [EquipmentController::class, 'index']);
        Route::get('/{id}', [EquipmentController::class, 'show']);
        Route::get('/scan/{code}', [EquipmentController::class, 'scanQR']);
        Route::get('/status/summary', [EquipmentController::class, 'statusSummary']);

        // Admin & Manager can create and update equipment - with rate limiting
        Route::middleware(['role:Admin,Manager', 'throttle:20,2'])->group(function () {
            Route::post('/', [EquipmentController::class, 'store']);
            Route::put('/{id}', [EquipmentController::class, 'update']);
            Route::post('/{id}/generate-qr', [EquipmentController::class, 'generateQR']);
        });

        // Manager only can delete equipment - with rate limiting
        Route::middleware(['role:Manager', 'throttle:20,2'])->group(function () {
            Route::delete('/{id}', [EquipmentController::class, 'destroy']);
        });
    });

    // Borrowing Routes - with rate limiting
    Route::prefix('borrowings')->group(function () {
        Route::get('/', [BorrowingController::class, 'index'])
            ->middleware(['role:Admin,Petugas,Manager']);
        Route::get('/active', [BorrowingController::class, 'active'])
            ->middleware(['role:Admin,Petugas,Manager']);
        Route::get('/my-borrowings', [BorrowingController::class, 'userBorrowings']);
        Route::get('/{id}', [BorrowingController::class, 'show']);

        // Pekerja & Petugas can create borrowing - strict rate limiting 10 req/2 min
        Route::post('/', [BorrowingController::class, 'store'])
            ->middleware(['role:Pekerja,Petugas', 'throttle:10,2']);
    });

    // Return Routes - with rate limiting
    Route::prefix('returns')->group(function () {
        Route::get('/', [ReturnController::class, 'index'])
            ->middleware(['role:Admin,Petugas,Manager']);
        Route::get('/{id}', [ReturnController::class, 'show']);

        // Pekerja & Petugas can create return - strict rate limiting 10 req/2 min
        Route::post('/', [ReturnController::class, 'store'])
            ->middleware(['role:Pekerja,Petugas', 'throttle:10,2']);
    });

    // User Management Routes (Admin only) - with rate limiting
    Route::prefix('users')->middleware(['role:Admin', 'throttle:30,2'])->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::put('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
        Route::post('/{id}/activate', [UserController::class, 'activate']);
    });

    // Report Routes (Manager & Admin) - with rate limiting
    Route::prefix('reports')->middleware(['role:Manager,Admin', 'throttle:30,2'])->group(function () {
        Route::post('/generate', [ReportController::class, 'generate']);
        Route::post('/export', [ReportController::class, 'export']);
        Route::get('/borrowing', [ReportController::class, 'borrowingReport']);
        Route::get('/return', [ReportController::class, 'returnReport']);
        Route::get('/damage', [ReportController::class, 'damageReport']);
        Route::get('/inventory', [ReportController::class, 'inventoryReport']);
    });
});
