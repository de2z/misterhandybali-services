<?php

namespace App\Http\Controllers;

use App\Http\Requests\MobileAppTokenRequest;
use App\Http\Resources\VendorCollection;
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

      $collection = (new VendorCollection(Vendor::latest()->paginate()))->usingpagination()->toArray($request);

      return $this->dataResponse($collection);

    }
    
    public function token(MobileAppTokenRequest $request) {

      $request->validated();

      return $this->requestToken('vendor' , $request, new Vendor);

    }
    
}
