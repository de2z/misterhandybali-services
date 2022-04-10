<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadTransactionProofRequest;
use App\Http\Traits\useResponse;
use App\Models\Job;
use App\Models\Transaction;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    use useResponse;

    public function uploadproof(UploadTransactionProofRequest $request, Job $job) {
        return response()->json($request->file('proof')->getFilename());
        $request->validate();

        $file = $request->file("proof");
        $path = $file->storeAs('payement_proof' , Carbon::now()->format('hiMYd').'_'.'payment_proof.'.$file->getClientOriginalExtension());

        try {

          $job->transaction()->first()->update([
            'payment_proof' => $path,
            'transaction_date' => Carbon::now()->format('Y-m-d'),
            'amount' => $request->payment_amount,
          ]);

          $job->timelines()->attach(6);

          return $this->successResponse();

        }catch(Exception $ex) {
          DB::rollBack();
          Storage::delete($path);
          return $this->errorResponse();
        }

    }

    public function list(Request $request) {

      $transaction = Transaction::with('job')->whereHas('job' , function ($query) use ($request) {
        $query->where('customer_id' , $request->user()->customer->id);
      })->latest('transaction_date')->paginate(15);

      $collection['data'] = collect($transaction->items())->map(function ($item) {
        return [
          'id' => $item->id,
          'date' => $item->transaction_date,
          'proof' => $item->payment_proof,
          'amount' => $item->amount,
          'deskripsi' => $item->job->description,
        ];
      });

      $collection['page'] = [
        'hasMore' => $transaction->hasMorePages(),
        'next'    => $transaction->nextPageUrl(),
        'prev'    => $transaction->previousPageUrl(),
        'total'   => $transaction->total(),
      ];

      return response()->json($collection);

    }

}
