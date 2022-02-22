<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GlobalController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\VendorController;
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

Route::post('token' , [TokenController::class , 'request']);

Route::post('login' , [AuthController::class , 'login'])->name('login');

/** 
 * Customer Public route 
*/

Route::post('customer/registration' , [CustomerController::class , 'store']);
Route::post('customer/token' , [CustomerController::class , 'token']);

/**
 * Vendor Public Route
 */

Route::post('vendor/token' , [VendorController::class , 'token']);

/*
  Validation Route
*/ 
Route::get('check/token/{user}' , [TokenController::class , 'checktoken'])->name('checktoken');
Route::get('validation/message' , [GlobalController::class , 'loadvalidationmessage']);
Route::get('contact/{contact}/check' , [ContactController::class , 'check']);

/**
 * Revoke Token
 */

Route::prefix('revoke')->group(function() {

  Route::delete('token' , [TokenController::class , 'revoke'])->middleware('auth:sanctum');
  Route::delete('token/{user}', [TokenController::class , 'revokegivenuser']);

});

/*
  Url only authenticated
*/   

Route::group([
  'middleware' => 'auth:sanctum'
] , function (){

  
  /**
  *
  * This route not spesific for user
  *
  * */

  Route::get('me' , [AccountController::class , 'me']);
  Route::delete('logout' , [AuthController::class , 'logout']);
  Route::get('job' , [JobController::class , 'index']);
  Route::get('job/{job}/verification' , [JobController::class, 'verification']);
  
  Route::prefix('contact')->group(function () {
    Route::post('{type}/{type_id}' , [ContactController::class, 'store'])->where(['type' => 'vendor|customer']);
    Route::put('{contact}/update' , [ContactController::class , 'update']);
    Route::put('{contact}/verified' , [ContactController::class , 'verified']);
  });

  /**
  *
  * This route spesific for admin
  *
  * */

  Route::middleware('role:admin')->group(function () {

    Route::prefix('resource')->group(function () {
      Route::get('count' , [GlobalController::class , 'count']);
      Route::get('search' , [GlobalController::class , 'search']);
    });

    Route::prefix('customer')->group(function () {
      Route::get('{customer}/restore' , [CustomerController::class , 'restore']);
      Route::get('{customer}/contact' , [CustomerController::class , 'contact']);
    });

    Route::prefix('service')->group(function () {
      Route::get('priceasoff' , [ServiceController::class , 'priceasoff']);
      Route::get('all' , [ServiceController::class , 'all']);
      Route::get('tree' , [ServiceController::class, 'tree']);
    });

    Route::prefix('vendor')->group(function () {
      Route::get('{vendor}/contact' , [VendorController::class, 'contacts']);
      Route::get('{vendor}/service' , [VendorController::class, 'services']);
      Route::put('{vendor}/service/{vendor_service}' , [VendorController::class , 'updateservice']);
      Route::delete('{vendor}/service/{vendor_service}', [VendorController::class , 'deleteservice']);
      Route::get('{vendor}/restore' , [VendorController::class, 'restore']);
    });

    Route::prefix('job')->group(function () {
      Route::get('status' , [JobController::class , 'status']);
      Route::put('{job}/status' , [JobController::class , 'updatestatus']);
      Route::get('{job}/restore' , [JobController::class , 'restore']);
    });

    Route::prefix('schedule')->group(function () {
      Route::post('{schedule}/staff' , [ScheduleController::class , 'storestaff']);
      Route::delete('{schedule}/staff' , [ScheduleController::class , 'deletestaff']);
    });
        
  });

 /**
  *
  * This route spesific for customer
  *
  * */

  Route::middleware('role:customer')->group(function () {

    Route::prefix('job')->group(function () {
      Route::get('{job}/vendor' , [JobController::class , 'vendor']);
      Route::get('{job}/payment' , [JobController::class , 'payment']);
      Route::get('{job}/schedule' , [JobController::class , 'schedule']);
    });

    Route::prefix('transaction')->group(function () {
      Route::post('{payment}/upload', [TransactionController::class , 'upload']);
    });
    
  });

  /**
   * 
   * Route Resources
   * 
   * */ 

  Route::resource('customer' , CustomerController::class)
      ->only(['index' , 'update' , 'destroy' , 'show'])
      ->middleware('role:admin');
  
  Route::resource('vendor' , VendorController::class)
      ->middleware('role:admin');
  
  Route::resource('schedule' , ScheduleController::class)
      ->only(['index' , 'update' , 'store' , 'destroy'])
      ->middleware('role:admin');
    
  Route::resource('service' , ServiceController::class)
      ->only(['index' , 'update' , 'store' , 'destroy', 'show'])
      ->middleware('role:admin');

  Route::resource('status' , StatusController::class)
      ->middleware('role:admin');

  Route::resource('payment' , PaymentController::class)
      ->only(['index'])
      ->middleware('role:admin');

  Route::resource('job' , JobController::class)
      ->only(['update' , 'destroy' , 'store'])
      ->middleware('role:customer');
      
});