<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login (Request $request) {

      $this->validateLogin( $request );

      if( Auth::guard('web')->attempt( $request->only(['username' , 'password']) ) ) {
        $request->session()->regenerate();

        return response()->json([], 204);
      
      } 
      
      return \response(['message' => 'Invalid credential !'] , 400);

    }

    public function logout(Request $request) {

      Auth::guard('web')->logout();

      $request->session()->invalidate();

      $request->session()->regenerateToken();

      return \response([] , 204);

    }

    private function validateLogin( Request $request ) {

      $validate = Validator::make($request->all() , [
        'username' => 'required',
        'password' => 'required',
      ]);

      if( $validate->fails() ) return \response(['message' => 'Validations error !'] , 400);

    }

}
