<?php

namespace App\Http\Controllers;

use App\Http\Resources\CustomerCollection;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

    public function store( Request $request ) {
      
      return $this->wrapperTransaction( $request , 
      
        [
          [
            'name'      => 'required',
            'address'   => 'required',
            'username'  => 'required|unique:users,username',
            'password'  => 'required|confirmed',
            'phone'     => 'required|unique:contacts,contact',
          ]
        ],

        [
          'query'   => function () use ($request) {
            
            $createCustomer = Customer::create( $request->only(['name' , 'address']) );

            User::create([
              'customer_id' => $createCustomer->id,
              'username'    => $request->username,
              'password'    => Hash::make($request->password),
              'type'        => 'customer'
            ]);
      
            $contact = new Contact([
              'type'        => 'phone',
              'contact'     => $request->phone,
              'verified'    => 0,
            ]);

            $contact = $createCustomer->contacts()->save($contact);
            
          },

          'success' => function( $data ) {

            return $this->dataResponse([
              'nama'  => $data->name,
              'status' => 'success'
            ] , 202);

          },

          'error' => function ($err) {
            return $this->errorResponse('Server error !' , 500);
          }

        ]
      );  
      
    }

    public function update( Request $request , Customer $customer ) {

      return $this
        ->modelUpdateHasChanged( $customer , $request , ['name' , 'address'] );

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

}
