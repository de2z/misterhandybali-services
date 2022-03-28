<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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

            return $user;

        });
        
        return $result ? $this->successResponse([
            'token' => $result->createToken($request->device_name. '\'s ' . $request->name)->plainTextToken,
            'nama' => $request->name,
            'id'   => $result->customer->id,
        ]) : $this->errorResponse(null , 500);
    }

}
