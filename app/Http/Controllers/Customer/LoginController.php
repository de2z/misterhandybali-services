<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerLoginRequest;
use App\Http\Traits\useResponse;
use App\Models\Customer;
use Exception;
use Illuminate\Support\Facades\Hash;
use Propaganistas\LaravelPhone\PhoneNumber;

class LoginController extends Controller
{
    use useResponse;

    public function __invoke(CustomerLoginRequest $request)
    {
        $request->validated();

        $loginuser = '';

        try {
            $loginuser = PhoneNumber::make($request->user , 'ID')->formatInternational();
        }catch(Exception $ex) {
            $loginuser = $request->user;
        }

        $user = Customer::where(function ($query) use ($loginuser) {
            $query->where('email' , $loginuser)->orWhere('phone' , $loginuser);
        });

        if( !$user->exists() ) {
            return $this->errorResponse( 'User tidak ditemukan !' , 400);
        }

        $user = $user->first();

        if( !Hash::check($request->password , $user->user->password) ){
            return $this->errorResponse('Password tidak sama dengan user !' , 400);
        }
        
        return $user ? $this->successResponse([
            'token' => $user->user->createToken($request->device_name. '\'s ' . $user->user->name)->plainTextToken,
            'nama' => $user->user->name,
            'id' => $user->id,
        ]) : $this->errorResponse(null , 500);
    
    }
}
