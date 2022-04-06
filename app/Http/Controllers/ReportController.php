<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index() {

        $collection = DB::table('transactions')->select(DB::raw('count(id) as `data`'), DB::raw("DATE_FORMAT(transaction_date, '%m-%Y') new_date"),  DB::raw('YEAR(transaction_date) year, MONTH(transaction_date) month'))
        ->groupby('year','month')
        ->get();

        return response()->json($collection);

    }
}
