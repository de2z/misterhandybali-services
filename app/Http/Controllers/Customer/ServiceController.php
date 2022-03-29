<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    
    public function index() {
        
        return response()->json(
            $this->collection(Service::latest('id')->get())
        );

    }

    private function collection( $items ) {

        return collect( $items )->map(function ($val) {
            return [
                'servis'    => $val->service,
                'id'        => $val->id,
                'kategori'  => $val->category_id,
                'harga'     => $val->price,
                'satuan'    => $val->price_as_off,
            ];
        });

    }

}
