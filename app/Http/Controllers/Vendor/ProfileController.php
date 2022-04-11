<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
  public function index(Request $request) {

    return response()->json(
        $this->collection( $request->user() )    
    ,200);

  }

  private function collection($resource) {
      return [
          'id' => $resource->vendor->id,
          'nama' => $resource->name,
          'email' => $resource->vendor->email,
          'ponsel' => $resource->vendor->phone,
          'profile_path' => $resource->vendor->profile_path
      ];
  }
}
