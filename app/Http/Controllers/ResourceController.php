<?php

namespace App\Http\Controllers;

use App\Http\Traits\ControllerHelper;
use App\Models\Customer;
use App\Models\Job;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Spatie\Searchable\ModelSearchAspect;
use Spatie\Searchable\Search;

class ResourceController extends Controller
{

  use ControllerHelper;
    
    public function chart(Request $request) {
        
        $chartData = [];

        if( $request->has('chart') && $request->chart ) {

            switch ($request->chart){

                case 'transaction':
                    
                  $labelData = collect([
                    'Jan', 
                    'Feb', 
                    'Mar', 
                    'Apr', 
                    'May', 
                    'Jun', 
                    'Jul', 
                    'Aug', 
                    'Sep',
                    'Oct', 
                    'Nov',
                    'Dec',
                  ]);

                  $year = $request->y ?? date('Y');

                  $transactioncollect = collect($labelData)->map(function ($month) use ($year) {
                    return Transaction::whereYear('transaction_date' , $year)
                      ->whereMonth('transaction_date' , date('m' , strtotime('01-'. $month . '-2000')))
                      ->orderBy('transaction_date' , 'ASC')->count();
                  });

                  $chartData = [
                    'labels' => $labelData,
                    'datasets' => [
                      [
                        'label' => 'Transaksi',
                        'borderWidth' => 1,
                        'data' => $transactioncollect,
                        'backgroundColor' => 'rgba(255, 99, 132, 0.5)',
                      ]
                    ]
                  ];

                break;

                case 'service':
                  
                    $labelData = collect([
                        'Jan', 
                        'Feb', 
                        'Mar', 
                        'Apr', 
                        'May', 
                        'Jun', 
                        'Jul', 
                        'Aug', 
                        'Oct', 
                        'Nov',
                        'Dec',
                    ]);

                    $year = $request->y ?? date('Y');

                    $parentService = 
                        Service::whereNull('category_id')->get();
                    
                    $dataSets = collect($parentService)->map(function ($service) use ($labelData , $year) {
                      return [
                        'label' => $service->service,
                        'borderColor' => "rgba(".rand(100,255).",".rand(100,255).",".rand(130, 170).", 0.5)",
                        'backgroundColor' => "rgba(".rand(100,255).",".rand(100,255).",".rand(130, 170).", 0.5)",
                        'data' => $labelData->map(function ($month) use ($year, $service) {
                          return Transaction::
                            whereYear('transaction_date' , $year)
                            ->whereMonth('transaction_date' , date('m' , strtotime('01-'. $month . '-2000')))
                            ->whereHas('job' , function ($job) use ($service) {
                              $job->whereHas('services' , function ($query) use ($service) {
                                $query->where('category_id' , $service->id)->orWhere('id' , $service->id);
                              });
                            })
                            ->orderBy('transaction_date' , 'ASC')->count();  
                        }),
                      ];
                    });


                    $chartData = [
                      'labels' => $labelData,
                      'datasets' => $dataSets,
                    ];

                  break;

            }

        }

        return response()->json($chartData);


    }

    public function job(Request $request) {

        $newJobsNotif = Job::latest()->get()
          ->map(function ($job) {
          return [
            'customer' => $job->customer->user->name,
            'description' => $job->description,
            'code' => $job->code,
            'location' => $job->location,
            'updated_at' => $job->timelines()->latest()->first()->pivot->created_at,
            'status' => $job->timelines()->latest()->first()->status,
            'hasPayment' => $job->transaction ?? null,
          ];
       })->filter(function ($job) use ($request)  {
         return $job['status'] === $request->job;
       });

       if ( $request->has('take') && $request->take !== null && is_numeric($request->take) ) {
         $data = $newJobsNotif;
         $newJobsNotif = $newJobsNotif->take($request->take);

         return response()->json([
           'data' => $newJobsNotif->values()->all(),
           'dataLeft' => ((count($data) - $request->take) > 0) ? (count($data) - $request->take) : 0,
         ]);

       }

        return response()->json($newJobsNotif->values()->all());

    }

    public function timeline(Request $request) {
        
        $jobs = Job::all();

        $jobs = collect($jobs)
        ->map(function ($item) {
            return [
              'code' => $item->code,
              'services' => collect($item->services)->map(function ($service) { return $service->service; }),
              'customer' => $item->customer->user->name,
              'status' => $item->timelines()->first()->status,
              'updated_at' =>  $item->timelines()->latest()->first()->pivot->created_at
            ];
        })->sortBy([
            ['updated_at' , 'desc']
        ]);
       
        if($request->has('status') && $request->status !== null) {
          $jobs = $jobs->filter(function ($val) use ($request) {
            return $val['status'] == $request->status;
          });
        }
       
        $paginate = $this->paginate($jobs->values() , 10);

        $collection['data'] = $paginate->items();

        $collection['page'] = [
          'currentPage' => $paginate->currentPage(),
          'lastPage' => $paginate->lastPage(),
        ];

        return response()->json( $collection );

    }

    public function search(Request $request) {
        
        $results = collect($request->all())->map(function ($val , $index) {
            return $this->searchResult($index , $val);
        })->toArray();

        return response()->json($results);

    }

    private function searchResult ($key , $value) {

        $searchvalue = '%'.mb_strtolower($value, 'UTF8') . '%';

        switch($key) {
            case "transaction":

                $searchtransaction = (new Search)
                    ->registerModel(Transaction::class, function(ModelSearchAspect $model) use ($searchvalue) {
                        $model
                        ->addSearchableAttribute('transaction_date')
                        ->orWhereHas('job' , function ($job) use ($searchvalue) {
                          $job->whereHas('customer' , function ($customer) use ($searchvalue) {
                            $customer->whereHas('user' , function ($user) use ($searchvalue) {
                              $user->where('name' , 'like' , $searchvalue);
                            });
                          });
                        })->latest('transaction_date');
                    })
                    ->limitAspectResults(15)->perform($value)->map(function ($val) {
                      return [
                        'title' => $val->title,
                        'url' => $val->url,
                        'data' => $this->customresult($val->title, $val),
                      ];
                    });

                return $searchtransaction;
            case "customer":

                $searchcustomer = (new Search)
                ->registerModel(Customer::class, function(ModelSearchAspect $model) use ($searchvalue) {
                    $model
                    ->addSearchableAttribute('phone')
                    ->orWhereHas('user', function ($query) use ($searchvalue) { 
                      $query->where('name' , 'like' , $searchvalue);
                    });
                })
                ->limitAspectResults(15)->perform($value)->map(function ($val) {
                  return [
                    'title' => $val->title,
                    'url' => $val->url,
                    'data' => $this->customresult($val->title, $val),
                  ];
                });;

                return $searchcustomer;
            
            case "job":

                $searchjob = (new Search)
                  ->registerModel(Job::class , function (ModelSearchAspect $model) use ($searchvalue){
                    $model->addSearchableAttribute('location')
                      ->orWhereHas('customer' , function ($customer) use ($searchvalue) {
                        $customer->whereHas('user' , function ($user) use ($searchvalue) {
                          $user->where('name' , 'LIKE' , $searchvalue);
                        });
                      })->orWhereHas('services' , function ($service) use ($searchvalue) {
                        $service->where('service' , 'LIKE' , $searchvalue);
                      })->latest();
                  })
                  ->limitAspectResults(15)->perform($value)->map(function ($val) {
                    return [
                      'title' => $val->title,
                      'url' => $val->url,
                      'data' => $this->customresult($val->title, $val)
                    ];
                  });

                return $searchjob;
            default:
            
                $searchall = (new Search)
                ->registerModel(Transaction::class, function(ModelSearchAspect $model) use ($searchvalue) {
                  $model
                  ->addSearchableAttribute('transaction_date')
                  ->orWhereHas('job' , function ($job) use ($searchvalue) {
                    $job->whereHas('customer' , function ($customer) use ($searchvalue) {
                      $customer->whereHas('user' , function ($user) use ($searchvalue) {
                        $user->where('name' , 'like' , $searchvalue);
                      });
                    });
                  })->latest('transaction_date');
                })->registerModel(Customer::class, function(ModelSearchAspect $model) use ($searchvalue) {
                  $model
                  ->addSearchableAttribute('phone')
                  ->orWhereHas('user', function ($query) use ($searchvalue) { 
                    $query->where('name' , 'like' , $searchvalue);
                  });
                })->registerModel(Job::class , function (ModelSearchAspect $model) use ($searchvalue){
                  $model
                  ->addSearchableAttribute('location')
                  ->orWhereHas('customer' , function ($customer) use ($searchvalue) {
                    $customer->whereHas('user' , function ($user) use ($searchvalue) {
                      $user->where('name' , 'LIKE' , $searchvalue);
                    });
                  })->orWhereHas('services' , function ($service) use ($searchvalue) {
                    $service->where('service' , 'LIKE' , $searchvalue);
                  })->latest();
                })->limitAspectResults(15)->perform($value)->map(function ($val) {
                  return [
                    'title' => $val->title,
                    'data' => $this->customresult($val->title, $val),
                  ];
                });
                  

              return $searchall;
        }

    }

    
    private function customresult($title , $searchable) {

      switch ($title) {
        case 'transaction':
          return [
            'transaction_date' => $searchable->searchable->transaction_date,
            'amount' => $searchable->searchable->amount,
            'payment_proof' => $searchable->searchable->payment_proof,
            'customer' => $searchable->searchable->job->customer->user->name,
          ];
        case 'customer':
          return [
            'customer' => $searchable->searchable->user->name,
            'total_transaksi' => Job::where('customer_id' , $searchable->searchable->id)->whereHas('transaction')->count(),
            'total_pembayaran' => collect($searchable->searchable->jobs()->whereHas('transaction')->get())->sum(function ($searchable) {
              return $searchable->transaction->amount;
            }),
          ];
        
        case 'job':
          return [
            'customer' => $searchable->searchable->customer->user->name,
            'status' => $searchable->searchable->timelines()->first()->status,
            'location' => $searchable->searchable->location,
            'description' => $searchable->searchable->description,
            'services' => collect($searchable->searchable->services)->map(function ($service) {
              return $service->service;
            }),
          ];
      }

    }

}
