<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReceiptController;

Route::get('/', [PublicController::class, 'homepage'])->name('home');


Route::get('/about-us', [ChefController::class, 'aboutUs'])->name('chefs');


Route::get('/receipts', [ReceiptController::class, 'receiptsList'])->name('receipts');

Route::get('/receipts/{nome}', [ReceiptController::class, 'receiptDetail'])->name('receipt.detail');