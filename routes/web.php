<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Categories CRUD Routes
    Route::resource('categories', CategoryController::class);
    Route::post('/categories/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('/categories/{id}/force-delete', [CategoryController::class, 'forceDelete'])->name('categories.forceDelete');

    // Products CRUD Routes
    Route::resource('products', ProductController::class);
    Route::post('/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    Route::delete('/products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete');

    // Transactions CRUD Routes
    Route::resource('transactions', TransactionController::class);
    Route::get('/transactions/{transaction}/restore', [TransactionController::class, 'restore'])->name('transactions.restore');
    Route::delete('/transactions/{transaction}/force-delete', [TransactionController::class, 'forceDelete'])->name('transactions.forceDelete');
    Route::get('/api/products/{product}/stock', [TransactionController::class, 'getProductStock'])->name('products.stock');

    // Customers CRUD Routes
    Route::resource('customers', CustomerController::class);

    // Reports Routes
    Route::get('/reports/sales', [ReportController::class, 'index'])->name('reports.sales');
    Route::get('/reports/sales/export', [ReportController::class, 'exportCSV'])->name('reports.sales.export');

    // Users Management Routes
    Route::resource('users', UserController::class);

    // Stock Management Routes
    Route::get('/stock', [StockController::class, 'dashboard'])->name('stock.dashboard');
    Route::get('/stock/adjust', [StockController::class, 'adjust'])->name('stock.adjust');
    Route::post('/stock/adjust', [StockController::class, 'store'])->name('stock.store');
    Route::get('/stock/history', [StockController::class, 'history'])->name('stock.history');
    Route::get('/stock/product/{product}', [StockController::class, 'productDetail'])->name('stock.product-detail');
    Route::get('/stock/export', [StockController::class, 'exportCSV'])->name('stock.export');

    // Discount Management Routes
    Route::resource('discounts', DiscountController::class);
    Route::post('/discounts/{discount}/toggle', [DiscountController::class, 'toggleActive'])->name('discounts.toggle');
    Route::get('/api/discounts/available', [DiscountController::class, 'available'])->name('discounts.available');

    // Promotion Management Routes
    Route::resource('promotions', PromotionController::class);
    Route::post('/promotions/{promotion}/toggle', [PromotionController::class, 'toggleActive'])->name('promotions.toggle');

    // Audit Logs Routes
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('/audit-logs/{audit_log}', [AuditLogController::class, 'show'])->name('audit-logs.show');
});

require __DIR__.'/auth.php';
