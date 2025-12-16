<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

// Menggunakan 'client' dan 'scope:admin'
Route::prefix('admin')->middleware(['client', 'scope:admin'])->group(function () {
    Route::get('/menus', [\App\Http\Controllers\Api\Admin\MenuController::class, 'index']);
    Route::post('/menus', [\App\Http\Controllers\Api\Admin\MenuController::class, 'store']);
    Route::put('/menus/{menu}', [\App\Http\Controllers\Api\Admin\MenuController::class, 'update']);
    Route::delete('/menus/{menu}', [\App\Http\Controllers\Api\Admin\MenuController::class, 'destroy']);
    
});