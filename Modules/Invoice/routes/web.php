<?php

use Illuminate\Support\Facades\Route;
use Modules\Invoice\App\Http\Controllers\InvoiceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('invoices')->group(function () {
    Route::get('/', [InvoiceController::class, 'index']);
    Route::post('/', [InvoiceController::class, 'transactionInvoice']);
    Route::get('{invoice}', [InvoiceController::class, 'show']);
    Route::put('{invoice}', [InvoiceController::class, 'update']);
    Route::patch('{invoice}/status', [InvoiceController::class, 'changeStatus']);
    Route::delete('{invoice}', [InvoiceController::class, 'destroy']);
    Route::get('/{invoice}/pdf', [InvoiceController::class, 'pdf'])
        ->name('invoices.pdf');
    Route::post('/issue/{transaction}', [InvoiceController::class, 'issue']);
    Route::get('/{invoice}/pdf', [InvoiceController::class, 'preview'])
        ->name('invoices.pdf.preview');

    Route::get('/{invoice}/pdf/download', [InvoiceController::class, 'download'])
        ->name('invoices.pdf.download');

});
