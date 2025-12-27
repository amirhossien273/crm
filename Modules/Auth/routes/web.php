<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\App\Http\Controllers\AuthController;
use Modules\Auth\App\Http\Controllers\UserController;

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

Route::group([], function () {
    Route::resource('auth', AuthController::class)->names('auth');
});

Route::prefix('users')->name('auth::users.')->group(function () {

    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::post('/', [UserController::class, 'store'])->name('store');

    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');

    Route::put('/{id}', [UserController::class, 'update'])->name('update');

    Route::delete('/{id}', [UserController::class, 'destroy'])->name('delete');

    Route::post('/{id}/toggle-active', [UserController::class, 'toggleActive'])->name('toggleActive');
});

Route::middleware('auth')->group(function () {
    Route::get('user/profile', [UserController::class, 'profile'])->name('auth::users.profile');
    Route::post('user/profile', [UserController::class, 'updateProfile'])->name('auth::users.updateProfile');

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
