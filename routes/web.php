<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\QuotePdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::resource('clients', ClientController::class)->except('destroy');
Route::patch('quotes/{quote}/status', [QuoteController::class, 'updateStatus'])->name('quotes.status');
Route::get('quotes/{quote}/pdf', QuotePdfController::class)->name('quotes.pdf');
Route::resource('quotes', QuoteController::class)->except('destroy');
