<?php

namespace App\Http\Controllers\Customer;

use App\Events\JobCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\JobOrderRequest;
use App\Http\Requests\UpdateJobRequest;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Job;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JobController extends Controller
{
    
    use useResponse, ControllerHelper;

    public function order(JobOrderRequest $request) {

        $request->validated();

        $result = DB::transaction(function () use ($request) {

            $job = Job::create([
              'description' => $request->order_description,
              'customer_id' => $request->order_customer,
              'location'    => json_encode($request->order_location),
            ]);
            
            $job->services()->attach($request->order_services);
            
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
            return $this->dataResponse(

              [
                'code' => $result->code,
                'deskripsi' => $result->description,
                'status'    => $result->timelines()->latest()->first()->status,
                'lokasi'    => $result->location,
                'created_at' => $result->created_at,
                'updated_at' => $result->updated_at,
                'schedule'   => null,
                'services'   => collect($result->services)->map(function ($service) {
                  return [
                    'service' => $service->service,
                    'harga'   => $service->price,
                    'satuan'  => $service->price_as_off
                  ];
                }),
              ]

            );
        }

        return $this->errorResponse(null , 500);

    }

    public function list(Request $request) {
      
      $jobs = (new Job())->where('customer_id' , $request->user()->customer->id)->latest()->get();

      $collection = [];

      $resources = collect($jobs)->map(function ($job) {
        
        return [
          'code' => $job->code,
          'deskripsi' => $job->description,
          'status'    => $job->timelines()->latest()->first()->status,
          'lokasi'    => $job->location,
          'cancel_description' => $job->cancel_denied,
          'created_at' => $job->created_at,
          'updated_at' => $job->updated_at,
          'schedule'   => $job->schedule ? [ 
            'tanggal' => $job->schedule->start, 
            'deskripsi' => $job->schedule->description,
            'vendors' => collect($job->schedule()->first()->vendors)->map(function ($vendor) {
              return $vendor->user->name;
            })
          ] : null,
          'services'   => collect($job->services)->map(function ($service) {
            return [
              'service' => $service->service,
              'harga'   => $service->price,
              'satuan'  => $service->price_as_off
            ];
          }),
        ];
      });

      if( ($request->has('status') && $request->status !== null) && ($request->status !== 'all') ){
        $resources = collect($resources)->filter(function ($val) use ($request) {
          return $val['status'] === $request->status;
        });
      }

      if( ($request->has('date') && $request->date !== null) && ($request->date !== 'all')){
        $resources = collect($resources)->filter(function ($val) use ($request) {
          return 
            Carbon::parse($val['created_at'])->format('Y-m-d') > Carbon::now()->subDays($request->date)->format('Y-m-d');
        });
      }

      $paginate = $this->paginate($resources , 5);

      $collection['data'] = $paginate->items();

      $collection['page'] = [
        'nextUrl' => $paginate->nextPageUrl(),
      ];

      return response()->json($collection);

    }

    public function show(Job $job) {
      return response()->json([
        'code' => $job->code,
        'deskripsi' => $job->description,
        'status'    => $job->timelines()->latest()->first()->status,
        'lokasi'    => $job->location,
        'cancel_description' => $job->cancel_denied,
        'created_at' => $job->created_at,
        'updated_at' => $job->updated_at,
        'schedule'   => $job->schedule ? [ 
          'tanggal' => $job->schedule->start, 
          'deskripsi' => $job->schedule->description,
          'vendors' => collect($job->schedule()->first()->vendors)->map(function ($vendor) {
            return $vendor->user->name;
          })
        ] : null,
        'services'   => collect($job->services)->map(function ($service) {
          return [
            'id' => $service->id,
            'servis' => $service->service,
            'harga'   => $service->price,
            'satuan'  => $service->price_as_off
          ];
        }),
      ]);
    }

    public function update(UpdateJobRequest $request, Job $job) {

      $result = DB::transaction(function () use ($request , $job) {

        $job->where('code' , $job->code)->update([
          'description' => $request->order_description,
          'customer_id' => $request->user()->customer->id,
          'location'    => json_encode($request->order_location),
        ]);

        $job->services()->sync($request->order_services);

        return $job;

      });

      if( $result ) {
        return $this->successResponse();
      }

      return $this->errorResponse();

    } 

    public function verification(Job $job) {
      $job->where('code' , $job->code)->first()->schedule()->update([
        'end' => (Carbon::now())->format('Y-m-d')
      ]);
  
      $job->timelines()->attach(7);
  
      return response()->json('success !');
    }

    public function cancel(Job $job, Request $request) {
      $job->where('code' , $job->code)->update([
        'denied_description' => $request->cancel_description
      ]);
  
      $job->timelines()->attach(2 , ['description' => 'customer']);
  
      return response()->json('success !');
    }

    public function pay(Job $job, Request $request) {
      $job->where('code' , $job->code)->transaction()->update([
        'transaction_date' => (Carbon::now())->format('Y-m-d'),
        'payment_proof' => $request->payment_proof,
        'amount'        => $request->payment_amount,
      ]);
  
      $job->timelines()->attach(4);
  
      return response()->json('success !');
    }

    public function progress(Job $job) {
      $job->timelines()->attach(5);
      return response()->json('success !');
    }

}
