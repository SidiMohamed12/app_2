<?php

use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Invoice routes
Route::prefix('invoices')->group(function () {
    Route::get('/', [InvoiceController::class, 'index']);
    Route::post('/', [InvoiceController::class, 'store']);
    Route::get('/{invoice}', [InvoiceController::class, 'show']);
    Route::get('/school/{school}', [InvoiceController::class, 'bySchool']);
});

// Payment routes
Route::prefix('payments')->group(function () {
    Route::get('/', [PaymentController::class, 'index']);
    Route::post('/', [PaymentController::class, 'receivePayment']); // Receive payment from school
    Route::get('/transaction/{code}', [PaymentController::class, 'getByTransactionCode']);
    Route::put('/{payment}/confirm', [PaymentController::class, 'confirm']);
    Route::put('/{payment}/refuse', [PaymentController::class, 'refuse']);
});

// Alternative route for receiving payments (for compatibility)
Route::post('/paiements', [PaymentController::class, 'receivePayment']);
