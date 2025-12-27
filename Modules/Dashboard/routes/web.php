<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\App\Http\Controllers\DashboardController;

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

// Modules/Dashboard/Routes/web.php
Route::middleware(['auth'])
    ->get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::middleware(['auth'])
    ->post('/dashboard/shortcuts/order',
        [DashboardController::class, 'updateShortcutOrder']
    )->name('dashboard.shortcuts.order');

