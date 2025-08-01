<?php

use App\Http\Controllers\SyncController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/sync/create', [SyncController::class, 'store']);
Route::put('/sync/update-by-code/{code_delivery}', [SyncController::class, 'updateByCode']);
Route::get('/deliveries', [SyncController::class, 'index']);









