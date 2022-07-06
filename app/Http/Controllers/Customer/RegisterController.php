<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Mail\UserVerificationMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    use ControllerHelper,
        useResponse;
    
    public function __invoke(CustomerStoreRequest $request)
    {
        $request->validated();

        $result = DB::transaction( function() use ($request) {
            
            $user = User::create([
                'name' => $request->name,
                'password' => Hash::make($request->password),
                'role' => 'customer',
            ]);
            
            $user->customer()->create([
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            $user->verification()->create([
              'token' => $this->randomString(34),
              'code' => $this->randomString(8),
              'expired_at' => Carbon::now()->addDay(),
            ]);

            $this->sendEmailVerificationCode($request->email, $user);

            return $user;

        });
        
        return $result ? $this->successResponse() : $this->errorResponse(null , 500);
    }

}
