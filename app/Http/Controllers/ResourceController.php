<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Transaction;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Searchable\ModelSearchAspect;
use Spatie\Searchable\Search;

class ResourceController extends Controller
{
    
    public function chart(Request $request) {
        
        $chartData = [];

        if( $request->has('chart') && $request->chart ) {

            switch ($request->chart){

                case 'transaction':
                    
                    $chartData = collect([
                        'Jan' => 0, 
                        'Feb' => 0, 
                        'Mar' => 0, 
                        'Apr' => 0, 
                        'May' => 0, 
                        'Jun' => 0, 
                        'Jul' => 0, 
                        'Aug' => 0, 
                        'Oct' => 0, 
                        'Nov' => 0, 
                        'Dec' => 0
                    ]);

                    $year = $request->y ?? date('Y');

                    $transactions = 
                        Transaction::whereYear('transaction_date' , $year)->orderBy('transaction_date' , 'ASC')->get();

                    $transactioncollect = collect($transactions)
                    ->filter(function ($transaction) {
                      return $transaction->job->timelines()->first()->status === 'done';
                    })
                    ->groupBy(function($transaction){
                        return Carbon::createFromFormat('Y-m-d H:i:s' , $transaction->transaction_date)->format('M');
                    })->map(function($transaction) {
                        return count($transaction);
                    });

                    $chartData = $chartData->replace($transactioncollect);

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

       if ( $request->has('take') && $request->take !== null && is_integer($request->take) ) {
         $newJobsNotif = $newJobsNotif->take($request->take);
       }

        return response()->json($newJobsNotif->values()->all());

    }

    public function timeline() {
        
        $timelines = Job::paginate();

        $collection['data'] = collect($timelines->items())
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
        ])->all();
        
        $collection['page'] = [
            'currentPage' => $timelines->currentPage(),
            'lastPage' => $timelines->lastPage(),
        ];

        return response()->json( $collection );

    }

    public function search(Request $request) {
        
        $results = collect($request->all())->map(function ($val , $index) {
            return $this->searchResult($index , $val);
        });

        return response()->json([ 'status' => $results ]);

    }

    private function searchResult ($key , $value) {
        
        switch($key) {
            case "vendor":
                
                $searchvendor = (new Search)
                    ->registerModel(Vendor::class, function(ModelSearchAspect $model) use ($value) {
                        $model
                        ->addSearchableAttribute('phone')
                        ->addExactSearchableAttribute('email')
                        ->orWhereHas('user', function ($query) use ($value) { 
                            $query->where('name' , 'like' , '%'.mb_strtolower($value, 'UTF8') . '%');
                        });
                    })
                    ->perform($value);

                return [$key => $searchvendor, 'value' => $value];
            case "transaction":
                return [];
            case "customer":
                return [];
            default:
                return [];
        }

    }

}
