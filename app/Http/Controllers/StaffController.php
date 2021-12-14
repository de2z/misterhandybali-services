<?php

namespace App\Http\Controllers;

use App\Http\Resources\StaffCollection;
use App\Http\Resources\StaffResources;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Contact;
use App\Models\Staff;
use App\Models\StaffService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    use useResponse,
        ControllerHelper;
    
    public function index(Request $request) {

      $staff = new Staff;

      $query = $staff
        ->searchable($request)
          ->orderSync()
            ->paginate();

      $collection = (new StaffCollection( $query ))
        ->usingpagination()
          ->toArray($request);
      
      return $this->dataResponse($collection);

    }

    public function store(Request $request) {

      $request->validate([
        'name'    => 'required',
        'services' => 'required|exists:job_services,id',
        'phone'   => 'required',
        'address' => 'required',
      ]);

      DB::beginTransaction();

      try {

        $staff = Staff::create($request->only('name'));

        $this
          ->upsertJobService($request->services, $staff->id);

        $address = new Contact([
          'type'      => 'address',
          'contact'   => $request->address,
          'verified'  => 0, 
        ]);
        
        $staff->contacts()->save($address);

        $phone = new Contact([
          'type'    => 'phone',
          'contact' => $request->phone,
          'verified'=> 0,
        ]);

        $staff->contacts()->save($phone);

        DB::commit();

        return $this->successResponse([
          'nama' => $staff->name,
        ] , 200);

      }catch (Exception $exc) {
        DB::rollBack();
        return $this->errorResponse('Failed Insert Data !', 500);
      }

    }

    public function update( Request $request , Staff $staff ) {

      DB::beginTransaction();

      try {

        $staff->update($request->only('name'));
        $this
          ->upsertJobService($request->services, $staff->id);
        
        // $staff->contacts()->assoic

      }catch (Exception $exc) {
        DB::rollBack();
        return $this->errorResponse('server error !' , 500);
      }

    }

    public function destroy( Staff $staff ) {

      $deleted = $staff->delete();

      return $deleted ? 
        $this->successResponse('Successfully Delete Data !' , 202) 
          : $this->errorResponse('Failed Delete Data' , 500);

    }

    public function restore($id) {
      
      $staff = Staff::
        onlyTrashed()
        ->findOrFail($id);

      $restored = $staff->restore();
      
      return !$restored ? $this->errorResponse('Failed Restore Data !' , 500) : 
        $this->successResponse('Restore ' . $staff->name . ' Successfully' , 202 );

    }

    public function show(Staff $staff , Request $request){
      
      return $this->dataResponse(( new StaffResources($staff) )->toArray($request));

    }

    // private function

    public function upsertJobService ( $services = [], $id ) {

      $data = [];

      foreach ( $services as $service ) {
        $data[] = [ 'staff_id' => $id, 'job_service_id' => $service ];
      }
      
      StaffService::upsert($data  , ['staff_id'] , ['job_service_id']);

    }

}
