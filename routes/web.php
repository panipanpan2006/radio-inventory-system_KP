<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// API Health Check
Route::get('/', function () {
    return response()->json([
        'app_name' => config('app.name'),
        'version' => '1.0.0',
        'message' => 'Radio Inventory Monitoring System API',
        'documentation' => url('/api/documentation'),
        'status' => 'active'
    ]);
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toIso8601String(),
        'database' => DB::connection()->getDatabaseName()
    ]);
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'loginWeb'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'registerWeb'])->name('register.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendResetCode'])->name('password.forgot.post');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset.form');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');
});

Route::post('/logout', [AuthController::class, 'logoutWeb'])->middleware('auth')->name('logout');

// Language Switcher Route
Route::get('/change-language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('change.language');

// Protected Web Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'showIndex'])->name('dashboard');

    // Web JSON API Routes (for AJAX calls with session auth)
    Route::prefix('web-api')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/dashboard/statistics', [DashboardController::class, 'statistics']);
        Route::get('/equipment', [EquipmentController::class, 'index']);
        Route::get('/equipment/{id}/borrowing-history', [EquipmentController::class, 'borrowingHistory'])->name('api.equipment.borrowing-history');
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::get('/borrowings', [BorrowingController::class, 'index']);
        Route::get('/returns', [ReturnController::class, 'index']);
    });

    // Equipment Management
    Route::get('/equipment', [EquipmentController::class, 'indexView'])->name('equipment.index');
    Route::get('/equipment/create', [EquipmentController::class, 'showCreate'])->name('equipment.create');
    Route::post('/equipment', [EquipmentController::class, 'storeWeb'])->name('equipment.store');
    Route::get('/equipment/{id}', [EquipmentController::class, 'showDetail'])->name('equipment.show');
    Route::get('/equipment/{id}/edit', [EquipmentController::class, 'showEdit'])->name('equipment.edit');
    Route::put('/equipment/{id}', [EquipmentController::class, 'updateWeb'])->name('equipment.update');
    Route::delete('/equipment/{id}', [EquipmentController::class, 'destroy'])->name('equipment.destroy');

    // Borrowing Management
    Route::get('/borrowings', [BorrowingController::class, 'indexView'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'showCreate'])->name('borrowings.create');
    Route::post('/borrowings', [BorrowingController::class, 'storeWeb'])->name('borrowings.store');
    Route::get('/borrowings/{id}', [BorrowingController::class, 'showDetail'])->name('borrowings.show');

    // Return Management
    Route::get('/returns', [ReturnController::class, 'indexView'])->name('returns.index');
    Route::get('/returns/create', [ReturnController::class, 'showCreate'])->name('returns.create');
    Route::post('/returns', [ReturnController::class, 'storeWeb'])->name('returns.store');
    Route::get('/returns/{id}', [ReturnController::class, 'showDetail'])->name('returns.show');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports/borrowing/pdf', [ReportController::class, 'borrowingPdf'])->name('reports.borrowing.pdf');
    Route::get('/reports/inventory/pdf', [ReportController::class, 'inventoryPdf'])->name('reports.inventory.pdf');
    // Profile (All authenticated users)
    Route::get('/profile', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profile/change-password', [UserController::class, 'showChangePassword'])->name('profile.password');
    Route::put('/profile/change-password', [UserController::class, 'updatePassword'])->name('profile.password.update');

    // User Management (Admin only)
    Route::middleware('role:Admin')->group(function () {
        Route::get('/users', [UserController::class, 'indexView'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'showCreate'])->name('users.create');
        Route::post('/users', [UserController::class, 'storeWeb'])->name('users.store');
        Route::get('/users/{id}', [UserController::class, 'showDetail'])->name('users.show');
        Route::get('/users/{id}/edit', [UserController::class, 'showEdit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'updateWeb'])->name('users.update');
        Route::post('/users/{id}/activate', [UserController::class, 'activateUser'])->name('users.activate');
        Route::get('/audit-logs', [ReportController::class, 'auditLogs'])->name('audit-logs.index');
    });
});

// Fallback route
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint not found. Please check API documentation.'
    ], 404);
});
