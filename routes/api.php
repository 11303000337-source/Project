<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Seller availability API
Route::get('/seller-availability/{seller}', [\App\Http\Controllers\SellerController::class, 'availability']);
Route::get('/seller-timeslots/{seller}', [\App\Http\Controllers\SellerController::class, 'timeSlots']);

// Location API
Route::get('/gewogs/{dzongkhagId}', [\App\Http\Controllers\OrderController::class, 'getGewogs']);
