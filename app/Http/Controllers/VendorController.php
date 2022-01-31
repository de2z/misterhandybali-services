<?php

namespace App\Http\Controllers;

use App\Http\Requests\MobileAppTokenRequest;
use App\Http\Requests\VendorStoreRequest;
use App\Http\Resources\VendorCollection;
use App\Http\Resources\VendorResources;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use TaylorNetwork\UsernameGenerator\Facades\UsernameGenerator;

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

    public function store (VendorStoreRequest $request) {

      $request->validated();

      $result = DB::transaction( function() use ($request) {
        
        $user = User::create([
          'username' => UsernameGenerator::generate($request->name),
          'password' => Hash::make($request->phone)
        ]);

        $vendor = Vendor::create([
          'name'    => $request->name,
          'address' => $request->address ?? null,
          'user_id' => $user->id,
        ]);

        $vendor->contacts()->save( 
          new Contact([ 
            'type' => 'phone', 
            'contact' => PhoneNumber::make($request->phone , 'ID')->formatInternational(),
          ])
        );

        return $vendor;

      });
      
      return $result ? $this->successResponse() : $this->errorResponse(null , 500);

    }

    public function token(MobileAppTokenRequest $request) {

      $request->validated();

      return $this->requestToken('vendor' , $request, new Vendor);

    }
    
}
