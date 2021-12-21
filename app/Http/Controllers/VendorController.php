<?php

namespace App\Http\Controllers;

use App\Http\Resources\VendorCollection;
use App\Http\Resources\VendorResources;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Contact;
use App\Models\Vendor;
use App\Models\VendorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Propaganistas\LaravelPhone\PhoneNumber;

class VendorController extends Controller
{
    use useResponse,
        ControllerHelper;

    public function index (Request $request) {

        $vendors = new Vendor();

        $query = $vendors
            ->searchable($request)
            ->orderSync()
              ->paginate();

        $collection = (new VendorCollection($query))
            ->usingpagination()->toArray($request);

        return $this->dataResponse($collection);
    }

    public function store (Request $request) {
        
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'status_id' => 'required|exists:statuses,id,belongs_to,vendor',
            'phone'   => 'required|phone:ID|unique:contacts,contact',
            'services' => 'required',
        ]);

        $results = DB::transaction(function () use ($request) {

            $vendor = Vendor::create($request->only(['name' , 'address' , 'status_id']));
    
            $vendor->contacts()->save(
              new Contact([ 'type' => 'phone', 'contact' => PhoneNumber::make($request->phone , 'ID')->formatInternational() ])
            );
            
            $services = [];

            foreach ($request->services as $service) {
                $services[] = new VendorService(['job_service_id' => $service]);
            }

            $vendor->services()->saveMany($services);

            return $vendor;
        
        });

        return $results ? 
            $this->successResponse($results) : $this->errorResponse(null , 500);


    }

    public function show (Vendor $vendor, Request $request) {
        return $this->dataResponse((new VendorResources($vendor))->toArray($request));
    }

    public function update (Request $request , Vendor $vendor) {

       return $this->modelUpdateHasChanged($vendor, $request);

    }
    
    public function destroy(Vendor $vendor) {

      $deleted = $vendor->delete();

      return $deleted ? 
        $this->successResponse('Successfully Delete Data !' , 202) 
          : $this->errorResponse('Failed Delete Data' , 500);

    }
    
    public function restore($id) {
      
      $vendor = Vendor::
        onlyTrashed()
        ->findOrFail($id);
      
      $vendor->user()->restore();

      $restored = $vendor->restore();
      
      return !$restored ? $this->errorResponse('Failed Restore Data !' , 500) : 
        $this->successResponse('Restore ' . $vendor->name . ' Successfully' , 202 );

    }

    public function contacts(Vendor $vendor) {
      
      $collection = collect($vendor->contacts)->map(function ($contact) {
        return [ $contact->type => $contact->contact ];
      })->all();

      return $this->dataResponse($collection);
    }

    public function services(Vendor $vendor) {
      
      $collection = collect($vendor->services)->map(function ($service) {
        return [
          'vendor_jasa_id' => $service->id,
          'jasa' => $service->service->name,
        ];
      })->all();

      return $this->dataResponse($collection);
    }
    
    public function updateservice(Vendor $vendor, VendorService $vendor_service, Request $request) {
      
      $request->validate([
        'job_service_id' => 'required',
      ]);

      $service = $vendor->services()->where('id' , $vendor_service->id)->first();

      if( !$service ) {
        return $this->errorResponse(null , 404);
      }
      return $this->modelUpdateHasChanged($service , $request);

    }

    public function deleteservice(Vendor $vendor, VendorService $vendor_service) {

      $service = $vendor->services()->where('id' , $vendor_service->id)->first();

      if( !$service ) {
        return $this->errorResponse(null , 404);
      }
      
      $deleted = $service->delete();

      return $deleted ? $this->successResponse() : $this->errorResponse('Failed Delete Data !' , 500);

    }
}
