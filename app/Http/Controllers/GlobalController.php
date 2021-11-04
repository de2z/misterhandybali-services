<?php

namespace App\Http\Controllers;

use App\Http\Traits\useResponse;
use App\Models\Customer;
use App\Models\Job;
use App\Models\Schedule;
use App\Models\Staff;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Spatie\Searchable\Search;

class GlobalController extends Controller
{
  use useResponse;

    function count () {
      
      $jobs         = Job::count();
      $staff        = Staff::count();
      $schedule     = Schedule::count();
      $customer     = Customer::count();
      $transaction  = Transaction::count();

      return $this->dataResponse( [
        'job' => $jobs,
        'staff' => $staff,
        'schedule' => $schedule,
        'customer'  => $customer,
        'transaction' => $transaction,
      ] , 200 );

    }

    function search (Request $request) {

      $result = (new Search())
        ->registerModel(Customer::class , 'name')
        ->registerModel(Staff::class , 'name')
        ->search($request->search);

      return $this->dataResponse($result);
      
    }

}
