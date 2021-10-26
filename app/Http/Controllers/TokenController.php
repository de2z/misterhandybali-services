<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class TokenController extends Controller
{
    public function request(Request $request) {

      $this->validationRequest($request);

      $checkUser = User::
        where('username' , $request->username)
          ->first();

      if( ($checkUser === null) ||  (Hash::check($request->password , $checkUser->password) === false) ) return \response(['message' => 'The provided credentials are incorrect'] , 400);

      $token = $checkUser->createToken($request->device)->plainTextToken;

      return response([
        'type'  => 'Bearer',
        'token' => $token,
      ] , 200);

    }

    public function revoke(Request $request) {

      $user = $request->user();

      $user->currentAccessToken()->delete();

      return response([] , 202);

    }

    private function validationRequest(Request $request) {

      $validation = Validator::make( $request->all(), [
        'username' => 'required',
        'password' => 'required',
        'device'  => 'required',
      ]);
      
      if( $validation->fails() ) return \response(['message' => 'Invaluid request !'] , 400);

    }
}
