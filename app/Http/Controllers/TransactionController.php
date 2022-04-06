<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    
    
    public function index() {

        $transactions = Transaction::latest('transaction_date')->paginate(20);

        $collection['data'] = collect($transactions->items())->map(function ($item) {
            return [
                'tanggal' => $item->transaction_date,
                'bukti'   => $item->payment_proof,
                'total'   => $item->amount,
            ];
        });

        $collection['page'] = [
            'currentPage' => $transactions->currentPage(),
            'lastPage' => $transactions->lastPage(),
        ];

        return response()->json($collection);

    }

}
