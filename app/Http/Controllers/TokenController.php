<?php

namespace App\Http\Controllers;

use App\Http\Config\ValidationMessage;
use App\Http\Requests\TokenRequest;
use App\Http\Traits\useResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TokenController extends Controller
{
  use useResponse;

    public function request(TokenRequest $request) {

      $request->validated();

      $checkUser = User::
        where('username' , $request->username)
          ->first();

      if( $checkUser->role === 'admin' ) {

        if( Hash::check($request->password , $checkUser->password) === true ) {

          // Generate Token
          $token = $checkUser->createToken('Test')->plainTextToken;
          
          return response([
            'type'  => 'Bearer',
            'token' => $token,
          ] , 200);

        }else{
          return $this->errorResponse( ValidationMessage::PASSWORD_NOT_MATCH );
        }

      }else{
        return $this->errorResponse( ValidationMessage::USER_NOT_ADMIN );
      }
      
    }

    public function revoke(Request $request) {

      $user = $request->user();

      $user->currentAccessToken()->delete();

      return response([] , 202);

    }

    public function revokegivenuser(User $user){

      $user->tokens()->delete();

      return $this->successResponse('Token Deleted !' , 202);

    }

    public function checktoken(User $user) {

      return $user->tokens()->exists() ? 
        response()->json('Token Already Exists' , 409) : 
          response()->json('User Doesn\'t Have Any Token !' , 202);

    }
}
