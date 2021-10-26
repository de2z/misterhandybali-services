<?php

namespace App\Http\Controllers;

use App\Http\Resources\StaffCollection;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Contact;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    use useResponse,
        ControllerHelper;
    
    public function index(Request $request) {

      $staff = new Staff;

      $query = $staff
        ->searchable($request)
          ->orderSync()
            ->paginate();

      $collection = (new StaffCollection( $query ))
        ->usingpagination()
          ->toArray($request);
      
      return $this->dataResponse($collection);

    }

    public function store(Request $request) {

      return $this->wrapperTransaction($request , 
        [
          [
            'name'      => 'required',
            'address'   => 'required',
            'phone'     => 'required|unique:contacts,contact',
          ]
        ],
        [
          'query' => function() use ($request) {

            $staffCreated = Staff::create($request->only(['name' , 'address']));
            
            $contact = new Contact([
              'type'        => 'phone',
              'contact'     => $request->phone,
              'verified'    => 0,
            ]);

            $contact = $staffCreated->contacts()->save($contact);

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

    public function update( Request $request , Staff $staff ) {

      return $this
        ->modelUpdateHasChanged( $staff , $request , ['name' , 'address'] );

    }

    public function destroy( Staff $staff ) {

      $deleted = $staff->delete();

      return $deleted ? 
        $this->successResponse('Successfully Delete Data !' , 202) 
          : $this->errorResponse('Failed Delete Data' , 500);

    }

    public function restore($id) {
      
      $staff = Staff::
        onlyTrashed()
        ->findOrFail($id);

      $restored = $staff->restore();
      
      return !$restored ? $this->errorResponse('Failed Restore Data !' , 500) : 
        $this->successResponse('Restore ' . $staff->name . ' Successfully' , 202 );

    }

}
