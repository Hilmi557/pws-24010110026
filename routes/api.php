<?php

use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\CityController;
use Illuminate\Support\Facades\Route;

Route::apiResource('provinces', ProvinceController::class);

Route::get('provinces/{province}/cities', [CityController::class, 'citiesByProvince']);

Route::apiResource('cities', CityController::class);
