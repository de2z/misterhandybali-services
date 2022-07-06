<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Vendor\LoginController as VLoginController;
use App\Http\Controllers\Customer\JobController as CSJobController;
use App\Http\Controllers\Customer\LoginController as CSLoginController;
use App\Http\Controllers\Customer\ProfileController as CSProfileController;
use App\Http\Controllers\Vendor\ProfileController as VProfileController;
use App\Http\Controllers\Vendor\JobController as VJobController;
use App\Http\Controllers\Customer\RegisterController;
use App\Http\Controllers\Customer\ServiceController as CSServiceController;
use App\Http\Controllers\Customer\TransactionController as CSTransactionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GlobalController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VerificationUserController;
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

Route::prefix('verification')->group(function () {
  Route::prefix('user')->group(function() {
    Route::get('token/{token}' , [VerificationUserController::class , 'token']);
    Route::post('code' , [VerificationUserController::class , 'code']);
  });
});

Route::post('send/notification' , [ResourceController::class , 'sendnotif']);

// Mobile Application
  // Customer
  Route::prefix('customer')->group(function() {

    Route::post('/' , RegisterController::class);
    Route::post('/login', CSLoginController::class);
    
    Route::middleware(['auth:sanctum' , 'role:customer'])->group(function() {
      Route::get('/me' , [CSProfileController::class , 'index']);
      Route::get('service' , [CSServiceController::class , 'index']);
      Route::post('order' , [CSJobController::class , 'order']);
      Route::get('order' , [CSJobController::class , 'list']);
      Route::get('order/{job}' , [CSJobController::class , 'show']);
      Route::put('order/{job}' , [CSJobController::class , 'update']);
      Route::get('transaction' , [CSTransactionController::class , 'list']);
      Route::post('upload/transaction/{job}' , [CSTransactionController::class , 'uploadproof']);
      Route::get('transaction/{job}' , [CSTransactionController::class , 'show']);
      
      Route::prefix('job')->group(function () {
        Route::post('{job}/cancel' , [CSJobController::class , "cancel"]);
        Route::post('{job}/verification' , [CSJobController::class , "verification"]);
        Route::post('{job}/progress', [CSJobController::class , 'progress']);
      });

      Route::post('update/fcm/token' , [ResourceController::class, 'updatefcmtoken']);

    });

  });

  // Vendor

  Route::prefix('vendor')->group(function () {
    Route::post('/login', VLoginController::class);
    Route::middleware(['auth:sanctum' , 'role:vendor'])->group(function() {
      Route::get('/me' , [VProfileController::class , 'index']);
      Route::get('job' , [VJobController::class , 'list']);
      Route::post('job/{job}/verification', [VJobController::class , 'verification']);
    });
  });


  Route::delete('/logout' , [TokenController::class , 'revoke'])->middleware('auth:sanctum');


// SPA Web Application

Route::post('login' , [AuthController::class , 'login'])->name('login');

Route::middleware(['auth:sanctum' , 'role:admin'])->group(function() {
  
  Route::get('search' , [ResourceController::class , 'search']);

  Route::get('me' , function () {
    return response()->json(['message' => 'OKE']);
  });
  
  Route::delete('logout' , [AuthController::class , 'logout']);



  Route::prefix('resource')->group(function () {
    Route::get('count' , [GlobalController::class , 'count']);
    Route::get('chart', [ResourceController::class , 'chart']);
    Route::get('job', [ResourceController::class , 'job']);
    Route::get('job/timeline' , [ResourceController::class , 'timeline']);
  });

  Route::prefix('customer')->group(function() {
    Route::get('/' , [CustomerController::class , 'index']);
  });

  Route::prefix('vendor')->group(function () {
    Route::get('/' , [VendorController::class , 'index']);
    Route::post('/' , [VendorController::class , 'store']);
    Route::get('avalible/{job}' , [VendorController::class , 'avaliable']);
    Route::get('{vendor}' , [VendorController::class , 'show']);
    Route::put('{vendor}' , [VendorController::class , 'update']);
    Route::put('{vendor}/status' , [VendorController::class, 'status']);
  });

  Route::prefix('service')->group(function() {
    Route::post('/' , [ServiceController::class , 'store']);
    Route::get('all' , [ServiceController::class , 'all']);
    Route::get('tree' , [ServiceController::class , 'tree']);
    Route::get('priceasoff' , [ServiceController::class , 'priceasoff']);
    Route::get('{service}' , [ServiceController::class, 'show']);
    Route::put('{service}' , [ServiceController::class, 'update']);
  });

  Route::prefix('job')->group(function () {
    Route::get('/', [JobController::class , 'index']);
    Route::get('{job}' , [JobController::class , 'show']);
    Route::post('{job}/cancel' , [JobController::class, 'cancel']);
    Route::post('{job}/verification' , [JobController::class , 'verification']);
    Route::post('{job}/progress' , [JobController::class , 'progress']);
    Route::post('{job}/payment' , [JobController::class , 'payment']);
    Route::post('{job}/payment/verification' , [JobController::class , 'paymentverification']);
  });

  Route::prefix('transaction')->group(function () {
    Route::get('/' , [TransactionController::class , 'index']);
  });

  Route::prefix('report')->group(function() {
    Route::get('/' , [ReportController::class , 'index']);
  });

  Route::prefix('schedule')->group(function () {
    Route::post('/' , [ScheduleController::class , 'store']);
    Route::get('{schedule}' , [ScheduleController::class , 'show']);
    Route::put('{schedule}' , [ScheduleController::class , 'update']);
  });
  
});

Route::post('password/update' , [AccountController::class , 'updatepassword'])->middleware('auth:sanctum');