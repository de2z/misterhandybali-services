<?php

namespace App\Http\Controllers;

use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Staff;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ContactController extends Controller
{
  use ControllerHelper, useResponse;

    public function check( $contact ) {

      $isExists = Contact::
        where('contact' , $contact)->where('')
        ->exists();
      
      return response(null, $isExists ? 200 : 204);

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
        'contact' => 'required',
      ]);

      $created = $model::find($type_id)->contacts()->save( new Contact([ 'type' => $request->type, 'contact' => $request->contact ]) );

      return $created ? $this->successResponse() : $this->errorResponse();

    }

}
