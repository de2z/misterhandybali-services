<?php

namespace App\Http\Controllers;

use App\Http\Resources\AccountCustomerResource;
use App\Http\Resources\AccountVendorResource;
use App\Http\Traits\useResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
  use useResponse;

    public function me(Request $request) {

      $user = $request->user();
      $role = $user->role;
      $account = [];

      switch ($role) {

        case 'admin':
            $account = [
              'username' => $user->username
            ];
          break;
        
        case 'vendor': 
            $account = (new AccountVendorResource($user));
          break;
        
        case 'customer':
            $account = (new AccountCustomerResource($user));
          break;

      }
      
      return $this->dataResponse($account);

    }

    public function updatepassword(Request $request) {
      
      $user = $request->user();

      if( Hash::check($request->old_password , $user->password) === false ) {
        return response()->json('Invalid Password' , 422);
      }

      $updated = $user->update([
        'password' => Hash::make($request->new_password),
      ]);

      if( !$updated ) {
        return $this->errorResponse(null , 500);
      }

      return $this->successResponse(null , 200);

    }
}
