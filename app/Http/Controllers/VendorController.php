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
            'phone' => 'required',
            'services' => 'required',
        ]);

        $results = DB::transaction(function () use ($request) {

            $vendor = Vendor::create($request->only('name'));
    
            $vendor->contacts()->saveMany([
                new Contact([ 'type' => 'phone', 'contact' => $request->phone ]),
                new Contact([ 'type' => 'address', 'contact' => $request->address ])
            ]);
            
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
    
    
}
