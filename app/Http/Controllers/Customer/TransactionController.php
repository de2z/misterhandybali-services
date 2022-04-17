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
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    use useResponse;

    public function uploadproof(UploadTransactionProofRequest $request, Job $job) {
        
        $request->validated();

        $file = $request->file("proof");
        $path = $file->storeAs('public/payment' , Carbon::now()->format('himYd').'_'.'proof.'.$file->getClientOriginalExtension());

        try {

          $job->transaction()->updateOrCreate(
            [ 'job_code' => $job->code ],
            [
              'payment_proof' => Str::replace('public' , 'storage' , $path),
              'transaction_date' => Carbon::now()->format('Y-m-d h:i:s'),
              'amount' => $request->payment_amount,
              'description' => $request->description,
            ]
          );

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
          'is_valid' => $item->job->timelines()->first()->status === "done" ? true: false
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

    public function show(Job $job) {
      
      $transaction = [
        'code' => $job->code,
        'service' => collect($job->services)->map(function ($service, $index) use ($job) {          
          $priceTimes = (array) json_decode($job->timelines()->first()->pivot->description);
          $priceTimes = (array) $priceTimes[0];
          $priceTimes = (int) $priceTimes[$service->id];
          
          return [
            'service' => $service->service,
            'times' => $priceTimes,
            'price' => $service->price,
            'satuan' => $service->price_as_off,
          ];
        }),
      ];

      return response()->json($transaction);

    }

}
