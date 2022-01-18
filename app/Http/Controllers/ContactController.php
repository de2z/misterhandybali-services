<?php

namespace App\Http\Controllers;

use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Propaganistas\LaravelPhone\PhoneNumber;

class ContactController extends Controller
{
  use ControllerHelper, useResponse;

    public function check( $contact ) {
      
      $contact = ($this->validphonenumber($contact)) ? PhoneNumber::make( $contact , 'ID')->formatInternational() : $contact;
      
      $isExists = Contact::
        where('contact' , $contact)
        ->exists();
      
      return response($isExists ? 'Contact Already Used !': 'You Can Use This Contact', $isExists ? 200 : 204);

    }

    public function update(Request $request , Contact $contact) {
      return $this->modelUpdateHasChanged($contact , $request);
    }

    public function verified(Contact $contact) {
      return $contact->update(['verified' => 1]);
    }

    public function store ( Request $request, $type, $type_id ) {

      
      switch ($type){
        case 'vendor': $model = Vendor::class; break;
        case 'customer' : $model = Customer::class; break;
      }

      $request->validate([
        'type' => 'required',
        'contact' => 'required|unique:contacts,contact'.($request->type === 'phone') ? "|phone:ID" : "",
      ]);

      $contact = ( $request->type === 'phone' ) ?  PhoneNumber::make($request->phone , 'ID')->formatInternational() : $request->contact;

      $created = $model::find($type_id)->contacts()->save( new Contact([ 'type' => $request->type, 'contact' => $contact ]) );

      return $created ? $this->successResponse() : $this->errorResponse();

    }

}
