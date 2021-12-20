<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GlobalController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TokenController;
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

Route::post('token' , [TokenController::class , 'request']);

Route::post('login' , [AuthController::class , 'login'])->name('login');

/*
  Customer Public route
*/ 

Route::post('customer' , [CustomerController::class , 'store']);
Route::post('customer/credential' , [CustomerController::class , 'credential']);
Route::get('customer/token/{user}' , [TokenController::class , 'customer']);

/*
  Validation Route
*/ 

Route::prefix('check')->group(function (){

  Route::get('token/{user}' , [TokenController::class , 'checktoken']);

});

/*
  Url only authenticated
*/   

Route::group([
  'middleware' => 'auth:sanctum'
] , function (){

  // Route for global response like count data , search, only access for admin
  
  Route::prefix('resource')->middleware('admin')->group( function (){

    Route::get('count' , [GlobalController::class , 'count']);
    Route::get('search' , [GlobalController::class , 'search']);

  });

  Route::get('me' , [AccountController::class , 'me']);

  Route::group([
    'middleware' => 'admin',
    'prefix'  => 'customer'
  ] , function () {

    Route::get('{customer}/restore' , [CustomerController::class , 'restore']);
    Route::get('{customer}/contact' , [CustomerController::class , 'contact']);

  });

  Route::group([
    'middleware' => 'admin',
    'prefix'  => 'vendor'
  ] , function () {
    Route::get('{vendor}/contact' , [VendorController::class , 'contacts']);
    Route::get('{vendor}/service' , [VendorController::class, 'services']);
    Route::put('{vendor}/service/{vendor_service}' , [VendorController::class , 'updateservice']);
    Route::delete('{vendor}/service/{vendor_service}', [VendorController::class , 'deleteservice']);
    Route::get('{vendor}/restore' , [VendorController::class , 'restore']);
  });

  Route::prefix('job')
    ->group(function () {

    Route::middleware('admin')->group(function() {
      Route::get('/' , [JobController::class , 'index']);
      Route::delete('{job}' , [JobController::class , 'destroy']);
      Route::get('{job}/restore' , [JobController::class , 'restore']);
    });

    Route::middleware('customer')->group(function () {
      Route::get('{job}/status' , [JobController::class , 'statusjob']);
      Route::post('/' , [JobController::class , 'store']);
    });

  });

  Route::prefix('schedule')
    ->group(function() {
      
      Route::middleware('admin')
        ->group(function() {
          Route::post('{schedule}/staff' , [ScheduleController::class , 'storestaff']);
          Route::delete('{schedule}/staff' , [ScheduleController::class , 'deletestaff']);
        });

  });

  Route::prefix('contact')->middleware('admin')->group(function () {
  
    Route::get('{contact}/check' , [ContactController::class , 'check']);
    Route::post('{type}/{type_id}' , [ContactController::class, 'store'])->where(['type' => 'vendor|customer']);
    Route::put('{contact}/update' , [ContactController::class , 'update']);
    Route::put('{contact}/verified' , [ContactController::class , 'verified']);
  
  });

  Route::
    resource('customer' , CustomerController::class)
      ->middleware('admin')->only(['index' , 'update' , 'destroy' , 'show']);
  
  Route::
    resource('vendor' , VendorController::class)
      ->middleware('admin');
  
  Route::
    resource('job' , JobController::class)
      ->only(['update' , 'destroy']);

  Route::
    resource('schedule' , ScheduleController::class)
      ->middleware('admin')->only(['index' , 'update' , 'store' , 'destroy']);
    
  Route::
    resource('service' , ServiceController::class)
      ->middleware('admin')->only(['index' , 'update' , 'store' , 'destroy']);
      
  Route::delete('token/revoke' , [TokenController::class , 'revoke']);
  Route::delete('logout' , [AuthController::class , 'logout']);

});