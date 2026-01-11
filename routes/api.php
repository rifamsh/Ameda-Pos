<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route; // Cukup satu saja
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;

// Hapus baris 8 yang isinya "use Illuminate\Support\Facades\Route;" tadi
// Endpoint Public (Login)
Route::post('/login', [AuthController::class, 'login']);

// Endpoint yang butuh Login (Protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Transaksi
    Route::post('/transactions', [TransactionController::class, 'store']);

    // Master Data (Produk & Kategori)
    Route::get('/products', [ProductController::class, 'index']);      // Langkah 1: Tampilkan semua
    Route::post('/products', [ProductController::class, 'store']);     // Tampilkan Tambah Data
    Route::get('/products/{id}', [ProductController::class, 'show']);  // Langkah 2: Tampilkan 1 data (TAMBAHKAN INI)
    Route::put('/products/{id}', [ProductController::class, 'update']); // Untuk Edit (TAMBAHKAN INI)
    Route::delete('/products/{id}', [ProductController::class, 'destroy']); // Untuk Hapus (TAMBAHKAN INI)
});
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
