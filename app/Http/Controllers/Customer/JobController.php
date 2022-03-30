<?php

namespace App\Http\Controllers\Customer;

use App\Events\JobCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\JobOrderRequest;
use App\Http\Traits\useResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Job;

class JobController extends Controller
{
    
    use useResponse;

    public function order(JobOrderRequest $request) {

        $request->validated();

        $result = DB::transaction(function () use ($request) {

            $job = Job::create([
              'description' => $request->description,
              'customer_id' => $request->user()->customer->id,
              'location'    => $request->location,
            ]);
            
            $job->services()->sync($request->services);
            
            $job->timelines()->attach(1);

            return $job;

        });

        if( $result ) {
            event(new JobCreated([
              'description' => $result->description,
              'customer'    => $result->customer->user->name,
              'code'        => $result->code,
              'status'      => $result->timelines()->first()->status,
            ]));
            return $this->successResponse();
        }

        return $this->errorResponse(null , 500);

    }

    public function list() {
      
      $jobs = (new Job())->latest()->paginate(15);

      $collection = [];

      $collection['data'] = collect($jobs->items())->map(function ($job) {
        return [
          'code' => $job->code,
          'deskripsi' => $job->description,
          'status'    => $job->timelines()->latest()->first()->status,
          'created_at' => $job->created_at,
          'updated_at' => $job->updated_at,
          'services'      => collect($job->services)->map(function ($service) {
            return [
              'service' => $service->service,
              'harga'   => $service->price,
              'satuan'  => $service->price_as_off
            ];
          }),
        ];
      });

      $collection['page'] = [
        'hasMore' => $jobs->hasMorePages(),
        'next'    => $jobs->nextPageUrl(),
        'prev'    => $jobs->previousPageUrl(),
        'total'   => $jobs->total(),
      ];

      return response()->json($collection);

    }

}
