<?php

namespace App\Http\Controllers;

use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Contact;
use App\Models\Staff;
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
      return $this->modelUpdateHasChanged( $contact, $request, ['contact'] );
    }

    public function verified(Contact $contact) {
      return $contact->update(['verified' => 1]);
    }
    
    public function staff(Staff $staff){
      
      $contact = Contact::where('contactable_id' , $staff->id)
        ->where('contactable_type' , Staff::class)
        ->get();

      return $this->dataResponse($contact);

    }

}
