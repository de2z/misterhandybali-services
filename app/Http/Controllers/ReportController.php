<?php

namespace App\Http\Controllers;

use App\Http\Traits\ControllerHelper;
use App\Models\Service;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{

  use ControllerHelper;
  
    public function index() {
        $transaction = Transaction::latest('transaction_date')->get();

        $transactions = collect($transaction)->groupBy(
          function ($transaction) {
            return Carbon::parse($transaction->transaction_date)->format('Y-m');
          }
        )->map(function ( $transaction ) {
          return [
            'year_month' => Carbon::parse($transaction[0]->transaction_date)->format('Y-m'),
            'total_transaction' => count($transaction),
            'top_services'             => $this->mostOrder($transaction),
          ];
        });
        
        $paginate = $this->paginate($transactions , 15);

        $collection['data'] = array_values($paginate->items());

        $collection['page'] = [
            'currentPage' => $paginate->currentPage(),
            'lastPage' => $paginate->lastPage(),
        ];
        

        return response()->json($collection);

    }

    private function mostOrder ( $service , $top = 3) {
      $arr = Arr::flatten(collect($service)->map(function ($job) {
        return collect($job->job->services)->map(function ( $service ) {
          return $service->pivot->service_id;
        });
      }));
      
      $mostorder = array_count_values($arr);
      arsort($mostorder);

      // $mostorder = key($mostorder);

      return collect(array_keys($mostorder))->filter(function ($_ , $key) use ($top) {
        return $key <= ($top - 1);
      })->map(function ($item) {
        return Service::find($item)->service;
      });
    }
}
