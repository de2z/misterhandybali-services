<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleStoreRequest;
use App\Http\Resources\ScheduleCollection;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Job;
use App\Models\Schedule;
use App\Models\Staff;
use App\Models\StaffSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
  
  use ControllerHelper,
    useResponse;

  public function index(Request $request) {

    $schedule = new Schedule();

    $query = $schedule
      ->searchable($request)
        ->latest('schedule_code')
          ->paginate();
   
    $collection = (new ScheduleCollection($query))
      ->usingpagination()
        ->toArray($request);

    return $this->dataResponse($collection);

  }

  public function show(Schedule $schedule) {
    return response()->json([
      'id' => $schedule->id,
      'start' => $schedule->start,
      'end' => $schedule->end,
      'description' => $schedule->description,
      'vendors' => collect($schedule->vendors)->map(function ($vendor) {
        return ['id' => $vendor->id, 'name' => $vendor->name];
      })
    ]);
  }

  public function store(ScheduleStoreRequest $request) {

    $request->validated();

    $result = DB::transaction(function () use ($request) {

      $job = Job::where( 'code' , $request->schedule_for)->first();

      $job->timelines()->attach(3);

      $schedule = Schedule::create([
        'start' => $request->schedule_start_date,
        'description' => $request->schedule_description,
        'job_code' => $request->schedule_for,
      ]);

      $schedule->vendors()->attach($request->schedule_vendors);

      return $schedule;

    });

    return $result ? 
        $this->successResponse('success' , 200) :
        $this->errorResponse('Failed Create' , 500);
  }

  public function storestaff(Request $request , Schedule $schedule) {

    if(  $request->has('staffs') === false ) return $this->errorResponse('Validation error !');

    return $this->wrapperTransaction($request , [
      [ 'staffs.*' => 'required|exists:staffs,id' ]
    ] , [
      
      'query' => function () use ($schedule , $request) {
        $idInsert = array_unique($request->staffs);
    
        DB::transaction(function() use ($schedule , $idInsert){
          array_map(function ($id) use ($schedule) {
            StaffSchedule::firstOrCreate(['schedule' => $schedule->schedule_code , 'staff' => $id]);
          } , $idInsert); 
        });
      },

      'error' => function() {
        return $this->errorResponse('Failed Create' , 500);
      },

      'success' => function () {
        return $this->successResponse('Create Succesfully' , 202);
      }

    ]);
  }

  public function update(Request $request , Schedule $schedule) {

    return $this
      ->modelUpdateHasChanged($schedule , $request , $schedule->getFillable() );

  }

  public function destroy(Schedule $schedule) {

    $deleted = $schedule->delete();

    return $deleted ? 
      $this->successResponse('Successfully Delete Data !' , 202) 
        : $this->errorResponse('Failed Delete Data' , 500);

  }
  
  public function restore($id) {
    
    $job = Schedule::
      onlyTrashed()
      ->findOrFail($id);
    
    $restored = $job->restore();
    
    return !$restored ? $this->errorResponse('Failed Restore Data !' , 500) : 
      $this->successResponse('Restore Successfully' , 202 );

  }

  public function deletestaff(Schedule $schedule , Request $request) {
    
    $valid = $this->validationRequest($request , [
      [ 'staffs.*' => 'required|exists:staffs,id' ]
    ]);

    if( $valid->fails() || $request->has('staffs') === false ) return $this->errorResponse('Validation error !');
    
    return $this->wrapperTransaction($request , null , [
      'query' => function () use ($schedule , $request) {

          array_map(function ($id) use($schedule) {
            StaffSchedule::where('schedule' , $schedule->schedule_code)->where('staff' , $id)->delete();
          } , $request->staffs);

      },
      'success' => function () {
        return $this->successResponse('Successfully delete staff' , 202);
      },
      'error' => function ($err) {
        return $this->errorResponse('Failed delete staff' , 500);
      }
    ]);


  }

}
