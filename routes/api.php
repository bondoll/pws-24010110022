<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CityController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('cities', CityController::class);
Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);

Route::apiResource('districts', DistrictController::class);
Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);