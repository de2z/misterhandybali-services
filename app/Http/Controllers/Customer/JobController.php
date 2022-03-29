<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobOrderRequest;
use App\Http\Traits\useResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Job;
use App\Models\JobService;

class JobController extends Controller
{
    
    use useResponse;

    public function order(JobOrderRequest $request) {

        $request->validated();

        $result = DB::transaction(function () use ($request) {

            $job = new Job;
            $job->description = $request->description;
            $job->customer_id = $request->user()->id;
            $job->location    = $request->location;
            
            $services = [];

            foreach($request->service_id as $id) {
                $services[] = new JobService(['service_id' => $id]);
            }
            

            $job->service()->saveMany( $services );

        });

        dd(Job::all());

        return $result ?
            $this->successResponse() : $this->errorResponse(null , 500);

    }

}
