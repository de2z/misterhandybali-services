<?php

namespace App\Http\Controllers;

use App\Http\Config\ValidationMessage;
use App\Http\Traits\useResponse;
use App\Models\Customer;
use App\Models\Job;
use App\Models\JobService;
use App\Models\Schedule;
use App\Models\Vendor;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Spatie\Searchable\Search;
use Illuminate\Support\Str;

class GlobalController extends Controller
{
  use useResponse;

    function count () {
      
      $jobs         = Job::count();
      $vendor        = Vendor::count();
      $schedule     = Schedule::count();
      $customer     = Customer::count();
      $transaction  = Transaction::count();
      $service      = JobService::where('parent_id' , '<>' , null)->count();

      return $this->dataResponse([
        'job'         => $jobs,
        'vendor'      => $vendor,
        'schedule'    => $schedule,
        'customer'    => $customer,
        'transaction' => $transaction,
        'service'     => $service,
      ] , 200 );

    }

    function search (Request $request) {

      $collection = [];
      
      if( $this->checkRequest( $request , 'search' ) ) {
        
        $result = (new Search())
          ->registerModel(Customer::class , 'name')
          ->registerModel(Vendor::class , 'name')
          ->search($request->search);
        
        $options = [
          'limit' => $this->checkRequest($request , 'limit' ) ? $request->limit : 7,
        ];
  
        $collection = collect($result)->groupBy('type')
          ->take($options['limit'])->map(function ($val) use ($options , $request) {
            
            $isMoreResults = ($options['limit'] < $val->count());

            $pathSearchLink = ( !$isMoreResults ) ? null : 
              url('api').'/'.Str::singular($val[0]->type).'?search='.$request->search;

            return [
              'results' => $val,
              'total'   => $val->count(),
              'more'    => $pathSearchLink, 
            ];

          });
        
      }


      return $this->dataResponse($collection);
      
    }

    // Private function

    private function checkRequest( Request $request , $name ) {

      if( $request->has($name) && $request->{$name} !== null ) {
        
        return true;
      
      }

      return false;

    }

    public function loadvalidationmessage () {
      return response()->json( ValidationMessage::load() );
    }

}
