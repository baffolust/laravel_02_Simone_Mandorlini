<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChefsController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReceiptsController;

Route::get('/', [PublicController::class, 'homepage'])->name('home');


Route::get('/about-us', [ChefsController::class, 'aboutUs'])->name('chefs');


Route::get('/receipts', [ReceiptsController::class, 'receiptsList'])->name('receipts');
