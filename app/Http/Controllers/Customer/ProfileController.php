<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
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
            'id' => $resource->customer->id,
            'nama' => $resource->name,
            'email' => $resource->customer->email,
            'ponsel' => $resource->customer->phone,
            'order_pekerjaan' => $resource->customer->jobs()->count(),
            'profile_path' => $resource->customer->profile_path,
            'order_selesai' => 0,
            'total_transaksi' => 0,
        ];
    }

}
