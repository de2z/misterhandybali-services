<?php

namespace App\Http\Controllers;

use App\Http\Resources\JobCollection;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class JobController extends Controller
{
  use ControllerHelper,
      useResponse;
  
  public function index (Request $request) {

    $jobs = (new Job())->latest()->get();

    $collection = [];
    
    $collect = collect($jobs)->map(function ($job) {
      return [
        'code' => $job->code,
        'deskripsi' => $job->description,
        'customer'  => $job->customer->user->name,
        'status'    => $job->timelines()->first()->status,
        'created_at' => $job->created_at,
        'updated_at' => $job->updated_at,
        'services'      => collect($job->services)->map(function ($service) {
          return $service->service;
        }),
        'jadwal' => $job->schedule ? $job->schedule->id : null,
      ];
    });

    if( $request->has('status') && $request->status !== null ) {
      $collect = $collect->filter(function ($val) use ($request) {
        return in_array( $val['status'] , explode( "-" ,$request->status));
      })->values();
    }

    $paginate = $this->paginate($collect , 15);

    $collection['data'] = $paginate->items();

    $collection['page'] = [
      'currentPage' => $paginate->currentPage(),
      'lastPage' => $paginate->lastPage(),
    ];
    

    return response()->json($collection);

  }

  public function show(Job $job) {
    return response()->json(
      [
        'customer' => $job->customer->user->name,
        'description' => $job->description,
        'location' => $job->location,
        'services'  => collect($job->services)->map(function ($service) {
          return [ 'service' => $service->service , 'id' => $service->id, 'satuan' => $service->price_as_off, 'harga' => $service->price];
        }),
        'vendors' => collect($job->schedule->vendors)->map(function ($vendor) { return $vendor->user->name; }),
        'hasPayment' => $job->transaction ?? null,
      ]
    );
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

  public function cancel(Job $job, Request $request) {

    $job->where('code' , $job->code)->update([
      'denied_description' => $request->cancel_description
    ]);

    $job->timelines()->attach(2 , ['description' => 'admin']);

    return response()->json('success !');

  }

  public function verification(Job $job) {
    
    $job->where('code' , $job->code)->first()->schedule()->update([
      'end' => (Carbon::now())->format('Y-m-d')
    ]);

    $job->timelines()->attach(7);
    return response()->json('success !');
  }

  public function progress(Job $job) {

    $job->timelines()->attach(5);

    return response()->json('success !');
  }

  public function payment(Job $job, Request $request) {
    $job->timelines()->attach(4 , [ 'description' => $request->description ]);

    return response()->json('success !');
  }

  public function paymentverification(Job $job) {
    $job->timelines()->attach(6);
    return response()->json('success !');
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
