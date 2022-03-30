<?php

use App\Http\Controllers\Customer\JobController as CSJobController;
use App\Http\Controllers\Customer\LoginController as CSLoginController;
use App\Http\Controllers\Customer\ProfileController as CSProfileController;
use App\Http\Controllers\Customer\RegisterController;
use App\Http\Controllers\Customer\ServiceController as CSServiceController;
use App\Http\Controllers\TokenController;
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

    Route::middleware(['auth:sanctum' , 'role:customer'])->group(function() {
      Route::get('/' , [CSProfileController::class , 'index']);
      Route::get('service' , [CSServiceController::class , 'index']);
      Route::post('order' , [CSJobController::class , 'order']);
      Route::get('order' , [CSJobController::class , 'list']);
    });

  });


  Route::delete('/logout' , [TokenController::class , 'revoke']);

    

// SPA Web Application

Route::post('login' , [AuthController::class , 'login'])->name('login');