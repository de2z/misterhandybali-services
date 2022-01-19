<?php

namespace App\Http\Controllers;

use App\Http\Resources\AccountCustomerResource;
use App\Http\Resources\AccountVendorResource;
use App\Http\Traits\useResponse;
use Illuminate\Http\Request;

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
}
