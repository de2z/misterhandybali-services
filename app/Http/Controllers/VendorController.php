<?php

namespace App\Http\Controllers;

use App\Http\Config\StatusTimeline;
use App\Http\Requests\MobileAppTokenRequest;
use App\Http\Requests\VendorStoreRequest;
use App\Http\Requests\VendorUpdateRequest;
use App\Http\Resources\VendorCollection;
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

    
    public function index (Request $request) {
      
      $collection = ( new VendorCollection(Vendor::latest()->paginate()) )->usingpagination()->toArray($request);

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
          'username' => UsernameGenerator::generate($request->vendor_name),
          'password' => Hash::make($request->vendor_password),
          'role'     => 'vendor'
        ]);

        $vendor = $user->vendor()->create([
          'name' => $request->vendor_name,
          'address' => $request->vendor_address,
        ]);

        $vendor->contacts()->save( 
          new Contact([ 
            'type' => 'phone', 
            'contact' => PhoneNumber::make($request->vendor_phone , 'ID')->formatInternational(),
          ])
        );

        $vendor->timelines()->save(
          new Timeline(StatusTimeline::VENDOR_REGISTER)
        );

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
