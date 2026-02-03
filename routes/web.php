<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\SystemController;

Route::get('/', function () {
    return redirect()->route('login');
});


// Authentication Routes
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('menu.access:dashboard');

    // Products
    Route::get('products/trash', [ProductController::class, 'trash'])->name('products.trash')->middleware('menu.access:gudang_kelola');
    Route::post('products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore')->middleware('menu.access:gudang_kelola');
    Route::delete('products/{product}/force-delete', [ProductController::class, 'forceDelete'])->name('products.force-delete')->middleware('menu.access:gudang_kelola');
    Route::get('products/print-barcode', [ProductController::class, 'printBarcode'])->name('products.print-barcode')->middleware('menu.access:gudang_lihat');
    Route::post('products/print-labels', [ProductController::class, 'printLabels'])->name('products.print-labels')->middleware('menu.access:gudang_lihat');
    Route::get('products/{product}/print-label', [ProductController::class, 'printSingleLabel'])->name('products.print-single-label')->middleware('menu.access:gudang_lihat');
  // AJAX Routes
    Route::get('api/products/search-barcode', [ProductController::class, 'searchByBarcode'])->name('products.search-barcode')->middleware('menu.access:gudang_lihat');
    Route::get('api/products/{id}/details', [ProductController::class, 'getProductDetails'])->name('products.details')->middleware('menu.access:gudang_lihat');
    Route::resource('products', ProductController::class)->middleware('menu.access:gudang_kelola');
    // Categories
    
    Route::get('categories/trash', [CategoryController::class, 'trash'])->name('categories.trash')->middleware('menu.access:kategori');
    Route::post('categories/{category}/restore', [CategoryController::class, 'restore'])->name('categories.restore')->middleware('menu.access:kategori');
    Route::delete('categories/{category}/force-delete', [CategoryController::class, 'forceDelete'])->name('categories.force-delete')->middleware('menu.access:kategori');
Route::resource('categories', CategoryController::class)->middleware('menu.access:kategori');
    // Users
    
    Route::get('users/trash', [UserController::class, 'trash'])->name('users.trash')->middleware('menu.access:manajemen_user');
    Route::post('users/{user}/restore', [UserController::class, 'restore'])->name('users.restore')->middleware('menu.access:manajemen_user');
    Route::delete('users/{user}/force-delete', [UserController::class, 'forceDelete'])->name('users.force-delete')->middleware('menu.access:manajemen_user');
Route::resource('users', UserController::class)->middleware('menu.access:manajemen_user');
    // Payment Methods
    
    Route::get('payment-methods/trash', [PaymentMethodController::class, 'trash'])->name('payment-methods.trash')->middleware('menu.access:metode_pembayaran');
    Route::post('payment-methods/{paymentMethod}/restore', [PaymentMethodController::class, 'restore'])->name('payment-methods.restore')->middleware('menu.access:metode_pembayaran');
    Route::delete('payment-methods/{paymentMethod}/force-delete', [PaymentMethodController::class, 'forceDelete'])->name('payment-methods.force-delete')->middleware('menu.access:metode_pembayaran');
Route::resource('payment-methods', PaymentMethodController::class)->middleware('menu.access:metode_pembayaran');
    // Stock Movements
    
    Route::get('stock-movements/bulk', [StockMovementController::class, 'bulk'])->name('stock-movements.bulk')->middleware('menu.access:stok_masuk');
    Route::post('stock-movements/bulk-store', [StockMovementController::class, 'bulkStore'])->name('stock-movements.bulk-store')->middleware('menu.access:stok_masuk');
Route::resource('stock-movements', StockMovementController::class)->middleware('menu.access:stok_masuk');
    // Kasir/Cashier
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index')->middleware('menu.access:pos');
    Route::post('/kasir/add-to-cart', [KasirController::class, 'addToCart'])->name('kasir.add-to-cart')->middleware('menu.access:pos');
    Route::post('/kasir/update-cart', [KasirController::class, 'updateCart'])->name('kasir.update-cart')->middleware('menu.access:pos');
    Route::post('/kasir/remove-from-cart', [KasirController::class, 'removeFromCart'])->name('kasir.remove-from-cart')->middleware('menu.access:pos');
    Route::post('/kasir/clear-cart', [KasirController::class, 'clearCart'])->name('kasir.clear-cart')->middleware('menu.access:pos');
    Route::post('/kasir/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout')->middleware('menu.access:pos');
    Route::get('/kasir/search-product', [KasirController::class, 'searchProduct'])->name('kasir.search-product')->middleware('menu.access:pos');
    Route::get('/kasir/get-totals', [KasirController::class, 'getTotals'])->name('kasir.get-totals')->middleware('menu.access:pos');
    Route::get('/kasir/print-receipt/{transactionCode}', [KasirController::class, 'printReceipt'])->name('kasir.print-receipt')->middleware('menu.access:pos');
    Route::post('/kasir/verify-pin', [KasirController::class, 'verifyPin'])->name('kasir.verify-pin')->middleware('menu.access:pos');
    Route::post('/kasir/remove-item', [KasirController::class, 'removeItem'])->name('kasir.remove-item')->middleware('menu.access:pos');

    // Transaction History
    Route::get('/transaction-history', [TransactionHistoryController::class, 'index'])->name('transaction-history.index')->middleware('menu.access:riwayat_transaksi');
    Route::get('/transaction-history/print-report', [TransactionHistoryController::class, 'printReport'])->name('transaction-history.print-report')->middleware('menu.access:riwayat_transaksi');
    Route::get('/transaction-history/export-excel', [TransactionHistoryController::class, 'exportExcel'])->name('transaction-history.export-excel')->middleware('menu.access:riwayat_transaksi');
    Route::get('/transaction-history/{transaction}', [TransactionHistoryController::class, 'show'])
        ->whereNumber('transaction')
        ->name('transaction-history.show')->middleware('menu.access:riwayat_transaksi');
    Route::get('/transaction-history/{transaction}/print-receipt', [TransactionHistoryController::class, 'printReceipt'])
        ->whereNumber('transaction')
        ->name('transaction-history.print-receipt')->middleware('menu.access:riwayat_transaksi');

    // Financial Report
    Route::get('/financial-report', [FinancialReportController::class, 'index'])->name('financial-report.index')->middleware('menu.access:laporan_keuangan');
    Route::get('/financial-report/print', [FinancialReportController::class, 'print'])->name('financial-report.print')->middleware('menu.access:laporan_keuangan');

    // System Management
    Route::prefix('system')->name('system.')->middleware(['log.activity'])->group(function () {
        // Settings
        Route::get('/settings', [SystemController::class, 'settings'])->name('settings')->middleware('menu.access:pengaturan');
        Route::post('/settings', [SystemController::class, 'updateSettings'])->name('settings.update')->middleware('menu.access:pengaturan');
        
        // Hak Akses (User Management)
        Route::get('/hak-akses', [SystemController::class, 'hakAkses'])->name('hak-akses')->middleware('menu.access:manajemen_hak_akses');
        Route::post('/hak-akses/save', [SystemController::class, 'saveHakAkses'])->name('hak-akses.save')->middleware('menu.access:manajemen_hak_akses');
        Route::post('/hak-akses/add-menu', [SystemController::class, 'addMenu'])->name('hak-akses.add-menu')->middleware('menu.access:manajemen_hak_akses');
        Route::get('/hak-akses/create', [SystemController::class, 'createUser'])->name('hak-akses.create')->middleware('menu.access:manajemen_user');
        Route::post('/hak-akses', [SystemController::class, 'storeUser'])->name('hak-akses.store')->middleware('menu.access:manajemen_user');
        Route::get('/hak-akses/{id}/edit', [SystemController::class, 'editUser'])->name('hak-akses.edit')->middleware('menu.access:manajemen_user');
        Route::put('/hak-akses/{id}', [SystemController::class, 'updateUser'])->name('hak-akses.update')->middleware('menu.access:manajemen_user');
        Route::delete('/hak-akses/{id}', [SystemController::class, 'deleteUser'])->name('hak-akses.delete')->middleware('menu.access:manajemen_user');
        
        // Log Activity
        Route::get('/log-activity', [SystemController::class, 'logActivityIndex'])->name('log-activity')->middleware('menu.access:log_activity');
        Route::delete('/log-activity/clear', [SystemController::class, 'clearLogs'])->name('log-activity.clear')->middleware('menu.access:log_activity');
        
        // Backup Database
        Route::get('/backup-database', [SystemController::class, 'backupDatabase'])->name('backup-database')->middleware('menu.access:backup_restore');
        Route::get('/backup-database/export', [SystemController::class, 'exportDatabase'])->name('backup-database.export')->middleware('menu.access:backup_restore');
        Route::post('/backup-database/import', [SystemController::class, 'importDatabase'])->name('backup-database.import')->middleware('menu.access:backup_restore');
        
        // Clear Cache
        Route::post('/clear-cache', [SystemController::class, 'clearCache'])->name('clear-cache')->middleware('menu.access:pengaturan');
    });
});
