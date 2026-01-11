<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TransactionController;

Route::post('/transactions', [TransactionController::class, 'store']);
Route::get('/', function () {
    return view('welcome');
});
