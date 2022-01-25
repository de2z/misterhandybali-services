<?php

namespace App\Http\Controllers;

use App\Http\Resources\JobCollection;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
  use ControllerHelper,
      useResponse;
  
  public function index (Request $request) {

    return $this->dataResponse($this->getjobs($request));

  }

  public function store(Request $request) {

    $valid = $this->validationRequest($request , [
      [
        'job'   => 'required',
        'description' => 'required',
        'job_location'  => 'required',
      ]
    ]);

    if( $valid->fails() ) return $this->errorResponse('Validation error !' , 400);
    
    $col = $request->all();
    $col['client'] = $request->user()->customer_id;
    
    $create = Job::create( $col );

    return $create ? 
      $this->successResponse('Create Succesfully' , 202) :
      $this->errorResponse('Failed Create' , 500);

  }

  public function update(Request $request , Job $job) {

    return $this
      ->modelUpdateHasChanged( $job , $request , $job->getFillable() );

  }

  public function destroy(Job $job) {

    $deleted = $job->delete();

    return $deleted ? 
      $this->successResponse('Successfully Delete Data !' , 202) 
        : $this->errorResponse('Failed Delete Data' , 500);

  }
  
  public function restore($id) {
    
    $job = Job::
      onlyTrashed()
      ->findOrFail($id);
    
    $restored = $job->restore();
    
    return !$restored ? $this->errorResponse('Failed Restore Data !' , 500) : 
      $this->successResponse('Restore Successfully' , 202 );

  }

  public function verification(Job $job) {

    

  }

  private function getjobs( Request $request ) {

    $job = new Job();

    switch($request->user()->role) {

      case 'admin':

          $data = (new JobCollection( $job->latest()->paginate() ))
            ->usingpagination()->toArray($request);

        break;
      
      case 'vendor':
          
          $data = ['vendor'];
        
        break;

      case 'customer':
          
          $data = ( new JobCollection( $job->where('customer_id') ) )
            ->usingpagination()->toArray($request);

        break;

    }

    return $data;

  }

}
