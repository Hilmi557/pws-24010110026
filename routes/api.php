<?php

use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\CityController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DistrictController;

Route::apiResource('provinces', ProvinceController::class);

Route::get('provinces/{province}/cities', [CityController::class, 'citiesByProvince']);

Route::apiResource('cities', CityController::class);

Route::get('cities/{city}/districts', [DistrictController::class, 'districtsByCity']);
Route::apiResource('districts', DistrictController::class);