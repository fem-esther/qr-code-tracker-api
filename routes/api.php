<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrCodeController;

Route::middleware('api')->group(function () {
    // QR Code Routes
    Route::get('/qr-codes', [QrCodeController::class, 'index'])->name('api.qr-codes.index');;
    Route::post('/qr-codes', [QrCodeController::class, 'store'])->name('api.qr-codes.store');
    Route::get('/qr-codes/{identifier}', [QrCodeController::class, 'show'])->name('api.qr-codes.show');
    Route::get('/qr-codes/{identifier}/stats', [QrCodeController::class, 'stats'])->name('api.qr-codes.stats');
});
