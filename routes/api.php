
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AsetApiController;
use App\Http\Controllers\Api\AuthApiController;

Route::prefix('v1')->group(function () {

    // API Authentication
    Route::post('/login', [AuthApiController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        
        Route::post('/logout', [AuthApiController::class, 'logout']);

        // API Data Aset
        Route::get('/asets', [AsetApiController::class, 'index']);
        Route::get('/asets/{id}', [AsetApiController::class, 'show']);
        Route::post('/asets', [AsetApiController::class, 'store']);
        Route::put('/asets/{id}', [AsetApiController::class, 'update']);
        Route::delete('/asets/{id}', [AsetApiController::class, 'destroy']);
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
