<?php

namespace App\Http\Controllers;

use App\Http\Requests\MobileAppTokenRequest;
use App\Http\Resources\CustomerCollection;
use App\Http\Resources\CustomerResource;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
  
  use useResponse, 
      ControllerHelper;

    public function index(Request $request) {

      $customers = User::where('role' , 'customer')->with('customer')->paginate();
      
      $collection['data'] = collect($customers->items())->map(function($val) {
        return (new CustomerResource($val));
      });

      $collection['page'] = [
        'currentPage' => $customers->currentPage(),
        'lastPage' => $customers->lastPage(),
      ];

      return $this->dataResponse($collection);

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

      $customer = new Customer;

      return $this->requestToken( 'customer' ,$request, $customer );

    }

}
