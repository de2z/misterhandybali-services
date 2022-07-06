<?php

namespace App\Http\Controllers;

use App\Http\Config\StatusTimeline;
use App\Http\Requests\MobileAppTokenRequest;
use App\Http\Requests\VendorStoreRequest;
use App\Http\Requests\VendorUpdateRequest;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\MapsHelper;
use App\Http\Traits\useResponse;
use App\Models\Job;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Propaganistas\LaravelPhone\PhoneNumber;

class VendorController extends Controller
{
    use useResponse,
        ControllerHelper, MapsHelper;

    
    public function index () {
      
      $vendors = User::where('role' , 'vendor')->whereHas('vendor')->latest()->paginate();
      
      $collection['data'] = collect($vendors->items())->map(function($val) {
        return [
          'id' => $val->vendor->id,
          'name' => $val->name,
          'aktif' => $val->vendor->is_active,
          'service' => isset($val->vendor->services) ?  
            collect($val->vendor->services)->map(function ($service) {
              return $service->service;
            })
          : [],
        ];
      });

      $collection['page'] = [
        'currentPage' => $vendors->currentPage(),
        'lastPage' => $vendors->lastPage(),
      ];

      return $this->dataResponse($collection);

    }

    public function show ( Vendor $vendor) {

      $resource = [
        'id' => $vendor->id,
        'name' => $vendor->user->name,
        'email' => $vendor->email,
        'phone' => $vendor->phone,
        'address' => $vendor->address->address,
        'services' => collect($vendor->services)->map(function($service) {
          return $service->id;
        }),
      ];

      return $this->dataResponse($resource);

    }

    public function update(VendorUpdateRequest $request, Vendor $vendor) {

      $request->validated();

      $vendor->user->name = $request->vendor_name;
      $vendor->phone = PhoneNumber::make($request->vendor_phone , 'ID')->formatInternational();
      $vendor->email = $request->vendor_email;

      $vendor->services()->sync($request->vendor_services);

      $vendor->address()->update([
        'address' => $request->vendor_address
      ]);

      $vendor->save();

      return response(200);

    }

    public function store(VendorStoreRequest $request) {
      
      $request->validated();

      $result = DB::transaction( function() use ($request) {
        
        $user = User::create([
          'name' => $request->vendor_name,
          'password' => Hash::make($request->vendor_password),
          'role'     => 'vendor'
        ]);

        $vendor = $user->vendor()->create([
          'phone' => PhoneNumber::make($request->vendor_phone , 'ID')->formatInternational(),
          'email' => $request->vendor_email,
        ]);
        
        $vendor->services()->sync($request->vendor_services);

        $vendor->address()->create([
          'address' => $request->vendor_address,
        ]);
        
        return $vendor;

      });
      
      return $result ? $this->successResponse() : $this->errorResponse(null , 500);

    }

    public function status(Vendor $vendor) {

      $vendor->is_active = $vendor->is_active ? 0 : 1;
      
      $saved = $vendor->save();

      return 
        $saved ? $this->successResponse() : $this->errorResponse();

    }

    public function token(MobileAppTokenRequest $request) {

      $request->validated();

      return $this->requestToken('vendor' , $request, new Vendor);

    }
    
    public function contacts(Request $request, Vendor $vendor) {

      $contacts = collect($vendor->contacts)->groupBy('type')->map(function ($val) { 
        return [
          'id' => $val[0]->id,
          'kontak' => $val[0]->contact,
          'verified' => $val[0]->verified
        ];
      })->toArray($request);

      return $this->dataResponse($contacts);

    }

    public function services(Vendor $vendor) {

      $collection = collect($vendor->services)->map(function ($val) {
        return [
          'id' => $val->service_id,
          'jasa' => $val->service->service
        ];
      });

      return response()->json($collection);

    }

    public function avaliable(Job $job) {
      
      $jobLocation = json_decode($job->location);
      $jobCoordinates = $jobLocation->coordinates;

      $serviceIds = collect($job->services)->map(function ($service) {
        return $service->id;
      })->toArray();

      $vendorNotAvalible = Schedule::with('vendors')
        ->whereHas('vendors' , function ($vendor) {
          $vendor->whereDoesntHave('address');
        })
        ->whereDoesntHave('vendors')
        ->orWhereNull('end')
        ->get()->map(function ($vendor) {
          return collect($vendor->vendors)->map(function($vendor) {
            return $vendor->id;
          });
        });

      $vendorNotAvalible = array_values(collect(Arr::flatten($vendorNotAvalible))->unique()->toArray());

      $vendorsAvalible = Vendor::whereNotIn( 'id' , $vendorNotAvalible )->whereHas('services' , (function ($service) use ($serviceIds) {
        $service->whereIn('id' , $serviceIds);
      }))->get()->map(function ($vendor) use ($jobCoordinates) {
        
        $vendorAddress = $vendor->address->address;
        $vendorAddress = json_decode($vendorAddress);
        $vendorCoordinates = $vendorAddress->coordinates;

        return [
          'id' => $vendor->id,
          'name' => $vendor->user->name,
          'distance_from_location' => $this->findDistance( $jobCoordinates, $vendorCoordinates )->toKM()->get(2),
        ];
      })->sortBy('distance_from_location')->values();

      return response()->json($vendorsAvalible);

    }

}
