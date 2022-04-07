<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index() {

        $transaction = Transaction::select([
            DB::raw("DATE_FORMAT(transaction_date , '%Y-%m') as month"),
            DB::raw("COUNT(id) as total_transaction"),
            DB::raw("COUNT(job.code)"),
            DB::raw("jobs.* , transactions.*"),
        ])
        ->join("jobs" , "jobs.code" , "=" , "transactions.job_code")
        ->groupBy("month")
        ->latest('transaction_date')->paginate();

        $collection['data'] = collect($transaction->items())->all();

        $collection['page'] = [
            'currentPage' => $transaction->currentPage(),
            'lastPage' => $transaction->lastPage(),
        ];

        return response()->json($collection);

    }
}
