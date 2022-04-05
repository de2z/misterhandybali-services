<?php

namespace App\Http\Controllers;

use App\Http\Config\StatusTimeline;
use App\Http\Requests\MobileAppTokenRequest;
use App\Http\Requests\VendorStoreRequest;
use App\Http\Requests\VendorUpdateRequest;
use App\Http\Resources\VendorResources;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Contact;
use App\Models\Timeline;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use TaylorNetwork\UsernameGenerator\Facades\UsernameGenerator;
use Propaganistas\LaravelPhone\PhoneNumber;

class VendorController extends Controller
{
    use useResponse,
        ControllerHelper;

    
    public function index () {
      
      $vendors = User::where('role' , 'vendor')->with('vendor')->paginate();
      
      $collection['data'] = collect($vendors->items())->map(function($val) {
        return (new VendorResources($val));
      });

      $collection['page'] = [
        'currentPage' => $vendors->currentPage(),
        'lastPage' => $vendors->lastPage(),
      ];

      return $this->dataResponse($collection);

    }

    public function show ( Request $request , Vendor $vendor) {

      $resource = ( new VendorResources($vendor) )->toArray($request);

      return $this->dataResponse($resource);

    }

    public function update(VendorUpdateRequest $request, Vendor $vendor) {

      $request->validated();

      $vendor->name = $request->vendor_name;
      $vendor->address = $request->vendor_address;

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
        
        return $vendor;

      });
      
      return $result ? $this->successResponse() : $this->errorResponse(null , 500);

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

}
