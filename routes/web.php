<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('sales/{sale}/invoice', [SaleController::class, 'invoice'])->name('sales.invoice');
