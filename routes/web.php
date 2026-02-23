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
use App\Http\Controllers\NotificationController;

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
Route::middleware(['auth', 'log.activity', 'ip.restrict'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'showIndex'])->name('dashboard');

    // Web JSON API Routes (for AJAX calls with session auth)
    Route::prefix('web-api')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/dashboard/statistics', [DashboardController::class, 'statistics']);
        Route::get('/equipment', [EquipmentController::class, 'index']);
        Route::get('/equipment/{id}/borrowing-history', [EquipmentController::class, 'borrowingHistory'])->name('api.equipment.borrowing-history');
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/activity', [UserController::class, 'activeActivity'])
            ->middleware('role:Manager,Admin');
        Route::get('/users/activity-list', [UserController::class, 'activityUsers'])
            ->middleware('role:Manager,Admin');
        Route::get('/users/nik/{nik}', [UserController::class, 'showByNik']);
        Route::post('/users/resolve-qr', [UserController::class, 'resolveWorkerQr']);
        Route::post('/users/worker-quick-create', [UserController::class, 'quickCreateWorker'])
            ->middleware('role:Petugas,Admin');
        Route::get('/users/{id}', [UserController::class, 'show'])->whereNumber('id');
        Route::get('/borrowings', [BorrowingController::class, 'index']);
        Route::get('/borrowings/{id}', [BorrowingController::class, 'show'])->whereNumber('id');
        Route::get('/borrowings/active-by-user', [BorrowingController::class, 'activeByUser']);
        Route::get('/worker/borrowings/history', [BorrowingController::class, 'workerHistoryData'])
            ->middleware('role:Pekerja');
        Route::get('/returns', [ReturnController::class, 'index']);
        Route::get('/notifications', [NotificationController::class, 'list']);
        Route::get('/system-logs', [ReportController::class, 'systemLogsData'])
            ->middleware('role:Admin');
    });

    // Equipment Management
    Route::get('/equipment', [EquipmentController::class, 'indexView'])->name('equipment.index');
    Route::get('/equipment/create', [EquipmentController::class, 'showCreate'])->name('equipment.create');
    Route::post('/equipment', [EquipmentController::class, 'storeWeb'])->name('equipment.store');
    Route::get('/equipment/{id}', [EquipmentController::class, 'showDetail'])->name('equipment.show');
    Route::get('/equipment/{id}/edit', [EquipmentController::class, 'showEdit'])->name('equipment.edit');
    Route::put('/equipment/{id}', [EquipmentController::class, 'updateWeb'])->name('equipment.update');
    Route::delete('/equipment/{id}', [EquipmentController::class, 'destroy'])
        ->middleware(['role:Manager', 'password.confirm'])
        ->name('equipment.destroy');

    // Borrowing Management
    Route::get('/borrowings', [BorrowingController::class, 'indexView'])->name('borrowings.index');
    Route::get('/borrowings/scan', [BorrowingController::class, 'showScanBorrow'])
        ->middleware('role:Petugas,Admin')
        ->name('borrowings.scan');
    Route::get('/borrowings/manual', [BorrowingController::class, 'showManualBorrow'])
        ->middleware('role:Petugas,Admin')
        ->name('borrowings.manual');
    Route::get('/borrowings/review', [BorrowingController::class, 'showReviewBorrow'])
        ->middleware('role:Petugas,Admin')
        ->name('borrowings.review');
    Route::get('/borrowings/create', [BorrowingController::class, 'showCreate'])->name('borrowings.create');
    Route::post('/borrowings', [BorrowingController::class, 'storeWeb'])->name('borrowings.store');
    Route::get('/borrowings/{id}', [BorrowingController::class, 'showDetail'])->name('borrowings.show');

    // Quick Borrowing with QR (New Contactless System)
    Route::get('/borrowings/quick', [BorrowingController::class, 'showQuickBorrow'])
        ->middleware('role:Petugas,Admin')
        ->name('borrowings.quick');
    Route::post('/borrowings/store-quick', [BorrowingController::class, 'storeQuickBorrow'])
        ->middleware('role:Petugas,Admin')
        ->name('borrowings.store-quick');
    Route::get('/borrowings/{id}/invoice', [BorrowingController::class, 'showInvoice'])
        ->name('borrowings.invoice');
    Route::get('/borrowings/{id}/invoice/pdf', [BorrowingController::class, 'downloadInvoicePDF'])
        ->name('borrowings.download-invoice');

    // Worker QR Code & History
    Route::get('/worker/qr-code', [UserController::class, 'workerQrCode'])
        ->middleware('role:Pekerja')
        ->name('worker.qr');
    Route::post('/worker/qr-code/refresh', [UserController::class, 'refreshWorkerQrCode'])
        ->middleware('role:Pekerja')
        ->name('worker.qr.refresh');
    Route::get('/worker/qr-code/png', [UserController::class, 'downloadWorkerQrPng'])
        ->middleware('role:Pekerja')
        ->name('worker.qr.png');
    Route::get('/worker/qr-code/pdf', [UserController::class, 'downloadWorkerQrPdf'])
        ->middleware('role:Pekerja')
        ->name('worker.qr.pdf');
    Route::get('/worker/borrowings/history', [BorrowingController::class, 'workerHistoryView'])
        ->middleware('role:Pekerja')
        ->name('worker.borrowings.history');

    // Return Management
    Route::get('/returns', [ReturnController::class, 'indexView'])->name('returns.index');
    Route::get('/returns/create', [ReturnController::class, 'showCreate'])->name('returns.create');
    Route::get('/returns/manual', [ReturnController::class, 'showManual'])->name('returns.manual');
    Route::get('/returns/create/items', [ReturnController::class, 'showCreateItems'])->name('returns.create-items');
    Route::get('/returns/lost-form/pdf', [ReturnController::class, 'downloadLostFormPdf'])->name('returns.lost-form-pdf');
    Route::get('/returns/{id}/invoice', [ReturnController::class, 'showInvoice'])->name('returns.invoice');
    Route::get('/returns/{id}/invoice/pdf', [ReturnController::class, 'downloadInvoicePdf'])->name('returns.download-invoice');
    Route::post('/returns', [ReturnController::class, 'storeWeb'])->name('returns.store');
    Route::post('/returns/batch', [ReturnController::class, 'storeBatch'])->name('returns.store-batch');
    Route::get('/returns/{id}', [ReturnController::class, 'showDetail'])->name('returns.show');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports/borrowing/pdf', [ReportController::class, 'borrowingPdf'])->name('reports.borrowing.pdf');
    Route::get('/reports/inventory/pdf', [ReportController::class, 'inventoryPdf'])->name('reports.inventory.pdf');
    Route::get('/reports/user-activity', [ReportController::class, 'userActivitySummary'])
        ->middleware('role:Manager,Admin')
        ->name('reports.user-activity');
    Route::get('/reports/user-activity/export', [ReportController::class, 'exportUserActivity'])
        ->middleware('role:Manager,Admin')
        ->name('reports.user-activity.export');

    // System Logs (Admin)
    Route::get('/system-logs', [ReportController::class, 'systemLogsView'])
        ->middleware('role:Admin')
        ->name('system-logs.index');
    Route::get('/system-logs/export', [ReportController::class, 'systemLogsExport'])
        ->middleware('role:Admin')
        ->name('system-logs.export');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    // Workers Data (Admin, Manager, Petugas)
    Route::get('/workers', [UserController::class, 'workersIndexView'])
        ->middleware('role:Admin,Manager,Petugas')
        ->name('workers.index');
    Route::get('/workers/{id}', [UserController::class, 'showWorker'])
        ->middleware('role:Admin,Manager,Petugas')
        ->whereNumber('id')
        ->name('workers.show');
    // Profile (All authenticated users)
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile.show');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profile/change-password', [UserController::class, 'showChangePassword'])->name('profile.password');
    Route::put('/profile/change-password', [UserController::class, 'updatePassword'])->name('profile.password.update');

    // User Management (Admin only)
    Route::middleware('role:Admin')->group(function () {
        Route::get('/users', [UserController::class, 'indexView'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'showCreate'])->name('users.create');
        Route::post('/users', [UserController::class, 'storeWeb'])->name('users.store');
        Route::get('/users/{id}', [UserController::class, 'showDetail'])->whereNumber('id')->name('users.show');
        Route::get('/users/{id}/edit', [UserController::class, 'showEdit'])->whereNumber('id')->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'updateWeb'])->whereNumber('id')->name('users.update');
        Route::post('/users/{id}/activate', [UserController::class, 'activateUser'])
            ->whereNumber('id')
            ->middleware('password.confirm')
            ->name('users.activate');
    });

    // User Activity (Manager)
    Route::get('/users/activity', [UserController::class, 'activityView'])
        ->middleware('role:Manager,Admin')
        ->name('users.activity');
});

// Fallback route
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint not found. Please check API documentation.'
    ], 404);
});
