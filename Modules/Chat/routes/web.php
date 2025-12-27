<?php

use Illuminate\Support\Facades\Route;
use Modules\Chat\App\Http\Controllers\ChatController;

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

Route::middleware(['auth'])->group( function () {
    Route::get('/chats', [ChatController::class, 'index'])->name("chats.index"); 
    Route::get('/chats/list', [ChatController::class, 'list']); 
    Route::post('/chats', [ChatController::class, 'store']); 
    Route::get('/chats/{chat}', [ChatController::class, 'show']); 
    Route::post('/chats/{chat}/messages', [ChatController::class, 'sendMessage']); 
});
