<?php

namespace App\Http\Controllers;

use App\Http\Config\ValidationMessage;
use App\Http\Requests\CheckCredentialRequest;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\MobileAppLoginRequest;
use App\Http\Requests\MobileAppTokenRequest;
use App\Http\Resources\CustomerCollection;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use TaylorNetwork\UsernameGenerator\Facades\UsernameGenerator;
use Propaganistas\LaravelPhone\PhoneNumber;

class CustomerController extends Controller
{
  
  use useResponse, 
      ControllerHelper;

    public function index(Request $request) {

      $customer = new Customer;
    
      $query = $customer
        ->searchable($request)
          ->orderSync()
            ->paginate();

      $collection = ( new CustomerCollection( $query ) )
        ->usingpagination()
        ->toArray($request);
      
      return $this->dataResponse($collection);

    }

    public function store( CustomerStoreRequest $request ) {
      
      $request->validated();

      $result = DB::transaction( function() use ($request) {
        
        $customer = Customer::create([
          'name' => $request->name,
          'address' => $request->address ?? null,
        ]);

        $customer->user()->create([
          'username' => UsernameGenerator::generate($customer->name),
          'password' => Hash::make($request->password),
        ]);

        $customer->contacts()->save( 
          new Contact([ 
            'type' => 'phone', 
            'contact' => PhoneNumber::make($request->phone , 'ID')->formatInternational(),
          ])
        );

        return $customer;

      });
      
      return $result ? $this->successResponse() : $this->errorResponse(null , 500);

    }

    public function update( Request $request , Customer $customer ) {
      
      return $this
        ->modelUpdateHasChanged( $customer , $request);

    }

    public function destroy(Customer $customer) {

      User::where('customer_id' , $customer->id)->delete();

      $deleted = $customer->delete();

      return $deleted ? 
        $this->successResponse('Successfully Delete Data !' , 202) 
          : $this->errorResponse('Failed Delete Data' , 500);

    }
    
    public function restore($id) {
      
      $customer = Customer::
        onlyTrashed()
        ->findOrFail($id);
      
      $customer->user()->restore();

      $restored = $customer->restore();
      
      return !$restored ? $this->errorResponse('Failed Restore Data !' , 500) : 
        $this->successResponse('Restore ' . $customer->name . ' Successfully' , 202 );

    }

    public function contact(Customer $customer) {
      
      $collection = collect( $customer->contacts )->map(function ($val) {
        return [
          $val->type => $val->contact
        ];
      });

      return response($collection);

    }

    public function token(MobileAppTokenRequest $request) {
      
      $request->validated();

      $login = User::
        where('username' , $request->login)
        ->where('role', 'customer')
        ->first();

      if( $login == null && $this->validphonenumber($request->login) ) {
        $login = Contact::where('contactable_type' , Customer::class)
          ->where('contact' , PhoneNumber::make($request->login , 'ID')->formatInternational())
          ->first();

        $login = Customer::find($login->contactable_id)->user;

      }

      if( $login === null ) return $this->errorResponse(ValidationMessage::USERNAME_NOT_FOUND , 404 , 'FORM_REQUEST_INVALID');

      if( !Hash::check( $request->password, $login->password ) ) return $this->errorResponse(ValidationMessage::PASSWORD_NOT_MATCH , 422 , 'FORM_REQUEST_INVALID');

      $token = $login->createToken($request->device, ['customer_Res'])->plainTextToken;
      
      return response([
        'token' => $token,
        'type' => 'Bearer',
        'user' => $login->customer
      ]);

      return $this->dataResponse($login);

    }

}
