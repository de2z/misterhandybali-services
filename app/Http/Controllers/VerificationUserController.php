<?php

namespace App\Http\Controllers;

use App\Http\Traits\useResponse;
use App\Models\UserVerification;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class VerificationUserController extends Controller
{
  
  use useResponse;

  public function token ($token) {

    $userVerification = UserVerification::
      where('token' , $token)
      ->first();

    if( ! $userVerification ) {
      return response()->json("Invalid Token !" , 400);
    }else{

      if( Carbon::parse($userVerification->expired_at)->isPast() ) {
        return response()->json("Token Has Been Expired !" , 410);
      }

      if( $userVerification->user->is_verified == 1 ) {
        return view('verified' , ['res' => 2]);
      }

      $userVerification->user()->update([
        'is_verified' => 1,
      ]);

      return view('verified' , ['res' => 1]);

    }

  }

  public function code (Request $request) {

    $validation = validator($request->all() , [
      'code' => 'required',
      'device_name' => 'required',
    ]);

    if( $validation->fails() ) {
      return response()->json($validation->errors() , 400);
    }

    $userVerification = UserVerification::
      where('code' , $request->code)
      ->first();

    if( ! $userVerification ) {
      return response()->json("Invalid Code !" , 400);
    }else{

      if( Carbon::parse($userVerification->expired_at)->isPast() ) {
        return response()->json("Token Has Been Expired !" , 410);
      }
      try {
        $userVerification->user()->update([
          'is_verified' => 1,
        ]);
  
        $user = $userVerification->user;
        
        return $this->successResponse([
          'token' => $user->createToken($request->device_name. '\'s ' . $user->name)->plainTextToken,
          'nama' => $user->name,
          'id' => $user->id,
        ]);
      }catch (Exception $ex) {
        return $this->errorResponse(null, 500);
      }

    }
  }

}
