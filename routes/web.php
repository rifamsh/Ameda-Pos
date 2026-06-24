<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PosController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\TransactionController;
use App\Http\Controllers\Web\ReportController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pos', [PosController::class, 'index'])->name('pos');
    Route::get('/pos/products/search', [PosController::class, 'searchProducts'])->name('pos.products.search');
    Route::get('/pos/products/barcode/{barcode}', [PosController::class, 'getProductByBarcode'])->name('pos.products.barcode');
    Route::post('/pos/transactions', [PosController::class, 'store'])->name('pos.transactions.store');

    Route::middleware('can:admin-access')->group(function () {
        Route::get('/products', [ProductController::class, 'index'])->name('products.list');
        Route::get('/products/data', [ProductController::class, 'data'])->name('products.data');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::get('/products/barcode/generate', [ProductController::class, 'generateBarcodeAjax'])->name('products.barcode.generate');
        Route::get('/products/{id}/barcode', [ProductController::class, 'printBarcode'])->name('products.barcode.print');

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/data', [CategoryController::class, 'data'])->name('categories.data');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/data', [TransactionController::class, 'data'])->name('transactions.data');
        Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('/transactions/{id}/pdf', [TransactionController::class, 'downloadReceipt'])->name('transactions.pdf');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/data', [ReportController::class, 'data'])->name('reports.data');
    });
});
