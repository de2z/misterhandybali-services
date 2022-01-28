<?php

namespace App\Http\Controllers;

use App\Http\Requests\MobileAppTokenRequest;
use App\Http\Resources\VendorCollection;
use App\Http\Resources\VendorResources;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Vendor;
use Illuminate\Http\Request;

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

    public function token(MobileAppTokenRequest $request) {

      $request->validated();

      return $this->requestToken('vendor' , $request, new Vendor);

    }
    
}
