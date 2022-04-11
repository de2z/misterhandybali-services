<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function list(Request $request) {

      $job = collect($request->user()->vendor->schedules)->map(function ( $schedule ) {
        return [
          'code' => $schedule->job->code,
          'service' => collect($schedule->job->services)->map(function ($service) { 
            return $service->service;
          }),
          'lokasi' => $schedule->job->location,
          'deskripsi_pekerjaan' => $schedule->job->description,
          'tanggal' => $schedule->start,
          'isFinished' => $schedule->end,
          'isCancel' => $schedule->job->cancel_denied,
        ];
      });

      return response()->json($job);

    }
}
