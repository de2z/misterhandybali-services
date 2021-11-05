<?php

namespace App\Http\Controllers;

use App\Http\Resources\AccountResource;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function me(Request $request) {

      if( $request->user()->type === 'admin' ){
        $account = true;
      }else{
        $account = ( new AccountResource( $request->user() ) )
          ->toArray($request);
      }

      return response($account, 200);

    }
}
