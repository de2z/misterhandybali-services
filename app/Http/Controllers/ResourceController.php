<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

                    $transactioncollect = collect($transactions)->groupBy(function($transaction){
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

    public function newjob(Request $request) {

        return response()->json(
            $request->user()->unreadNotifications
        );

    }

    public function timeline() {
        
        $timelines = DB::table('job_status')
            ->select(DB::raw('users.name, users.id, customers.id , job_status.*, statuses.id, statuses.description as status_description, statuses.status, jobs.code, jobs.customer_id'))
            ->join('statuses', 'statuses.id', '=', 'job_status.status_id')
            ->join('jobs', 'jobs.code', '=', 'job_status.job_code')
            ->join('customers', 'customers.id', '=', 'jobs.customer_id')
            ->join('users', 'users.id', '=', 'customers.user_id')
            ->paginate(10);

        $collection['data'] = collect($timelines->items())
        ->map(function ($item) {
            return [
                'customer' => $item->name,
                'status'   => $item->status,
                'code'     => $item->job_code,
                'description' => $item->status_description,
                'created_at' => $item->created_at,
                'services'   => collect(
                    DB::table('job_service')->where('job_code' , $item->job_code)
                    ->join('services' , 'services.id' , '=' , 'job_service.service_id')
                    ->get()
                )->map(function ($service) {
                    return $service->service;
                })
            ];
        })->sortBy([
            ['created_at' , 'desc']
        ])->all();
        
        $collection['page'] = [
            'currentPage' => $timelines->currentPage(),
            'lastPage' => $timelines->lastPage(),
        ];

        return response()->json( $collection );

    }

}
