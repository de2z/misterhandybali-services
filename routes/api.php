<?php

use App\Http\Controllers\Customer\LoginController as CSLoginController;
use App\Http\Controllers\Customer\ProfileController as CSProfileController;
use App\Http\Controllers\Customer\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('test' , function () {
  return response()->json('Hi There !');
});

// Mobile Application
  // Customer
  Route::prefix('customer')->group(function() {

    Route::post('/' , RegisterController::class);
    Route::post('/login', CSLoginController::class);

    Route::middleware('auth:sanctum')->group(function() {
      Route::get('/' , [CSProfileController::class , 'index']);
    });

  });


// SPA Web Application

Route::post('login' , [AuthController::class , 'login'])->name('login');