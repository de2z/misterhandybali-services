<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadTransactionProofRequest;
use App\Models\Job;
use App\Models\Transaction;

class TransactionController extends Controller
{
    
    public function uploadproof(UploadTransactionProofRequest $request, Job $job) {

        $request->validate();

        // Transaction::create();

        return response()->json('OKE');

    }

    public function list() {

        return response()->json([]);

    }

}
