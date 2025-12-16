<?php

use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| API routes for M2M admin access using Passport client_credentials.
|
*/

Route::prefix('admin')->middleware(['auth:api', 'scopes:admin'])->group(function () {
    // Menus (CRUD) untuk Admin M2M
    Route::get('/menus', [\App\Http\Controllers\Api\Admin\MenuController::class, 'index']);
    Route::post('/menus', [\App\Http\Controllers\Api\Admin\MenuController::class, 'store']);
    Route::put('/menus/{menu}', [\App\Http\Controllers\Api\Admin\MenuController::class, 'update']);
    Route::delete('/menus/{menu}', [\App\Http\Controllers\Api\Admin\MenuController::class, 'destroy']);
});