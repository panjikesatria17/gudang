<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Invoice\InvoiceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware('auth')->name('dashboard');

// simple login placeholder for tests and auth middleware
Route::get('/login', function(){ return view('auth.login'); })->name('login');

Route::get('/invoice/{invoice}', [InvoiceController::class, 'show'])->name('invoice.show');
Route::get('/invoice/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoice.pdf');
Route::get('/invoice/{invoice}/thermal', [InvoiceController::class, 'thermal'])->name('invoice.thermal');
Route::post('/invoice/{invoice}/print', [InvoiceController::class, 'print'])->name('invoice.print')->middleware('auth');

use App\Http\Controllers\Order\OrderController;

Route::resource('orders', OrderController::class)->middleware('auth');
Route::post('orders/{order}/transition', [OrderController::class, 'transition'])->name('orders.transition')->middleware('auth');

// Printers management (per-tenant)
Route::middleware(['auth'])->group(function(){
    Route::get('printers', [\App\Http\Controllers\Printer\PrinterController::class, 'index'])->name('printers.index');
    Route::get('printers/create', [\App\Http\Controllers\Printer\PrinterController::class, 'create'])->name('printers.create');
    Route::post('printers', [\App\Http\Controllers\Printer\PrinterController::class, 'store'])->name('printers.store');
    Route::get('printers/{printer}', [\App\Http\Controllers\Printer\PrinterController::class, 'show'])->name('printers.show');
});
