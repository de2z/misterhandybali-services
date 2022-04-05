<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceStoreRequest;
use App\Http\Resources\ServiceResource;
use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    
    use useResponse,
        ControllerHelper;

    public function index (Request $request) {

        $service = new Service();

        $query = $service
            ->searchable($request)
            ->orderSync()
            ->where('parent_id' , null)
            ->get();

        $collection = [];  

        foreach( $query as $service ) {
        
        
            if( count( $service->childs ) ) {

                $collection[] = [
                    'id'   => $service->id,
                    'jasa' => $service->service,
                    'kategori' => $this->manageChild($service->childs),
                ];

            }else{

                $collection[] = [
                    'id' => $service->id,
                    'jasa' => $service->service,
                    'harga' => $service->price,
                    'harga_dihitung' => $service->price_as_off
                ];

            }

        }
        

        return $this->dataResponse( $collection );

    }

    public function store (ServiceStoreRequest $request) {

        $request->validated();

        $create = Service::create([
            'service' => $request->jasa_name, 
            'category_id' => $request->jasa_kategori, 
            'price_as_off' => $request->jasa_harga_dihitung, 
            'price' => $request->jasa_harga, 
            'description' => $request->jasa_keterangan,
        ]);
        
        if( !$create ) {
            return $this->errorResponse( 'Server Error !' , 500);
        }

        return $this->successResponse();

    }

    public function update (Request $request, Service $service) {

       $validated = validator($request->all() , [
         'jasa_name' => 'required',
       ]);

       if( $validated->fails() ){
         return $this->errorResponse('Input Failed' , 400);
       }

       $updated = $service->update([
        'service' => $request->jasa_name, 
        'category_id' => $request->jasa_kategori, 
        'price_as_off' => $request->jasa_harga_dihitung, 
        'price' => $request->jasa_harga, 
        'description' => $request->jasa_keterangan,
       ]);

       if( !$updated ) {
        return $this->errorResponse( 'Server Error !' , 500);
    }

    return $this->successResponse();

    }

    public function destroy (Service $service) {
        
        $result = DB::transaction(function () use ($service) {

            if ($service->childs->count() > 0) {
                $this->deleteChild($service->childs);
            }

            $deleted = $service->delete();

            return $deleted;

        });
        
        return $result ? 
            $this->successResponse() : $this->errorResponse();
        
    }

    public function priceasoff() {
        
        $collection = collect( Service::where('price_as_off' , '<>' , null)->get() )
            ->groupBy('price_as_off')
            ->toArray();

        $data = [];

        foreach(array_keys($collection) as $val) {
            $data[] = ['tipe' => $val];
        }

        return $this->dataResponse($data);

    }

    public function all() {
        $data = Service::select('id','service as jasa')->get()->toArray();

        return $this->dataResponse($data);
    }

    public function show(Request $request , Service $service) {

        $data = (new ServiceResource($service))->toArray($request);

        return $this->dataResponse($data);
    }

    public function tree(Request $request) {
        $service = new Service();

        $query = $service
            ->searchable($request)
            ->orderSync()
            ->where('category_id' , null)
            ->get();

        $collection = [];  

        foreach( $query as $service ) {
        
        
            if( count( $service->childs ) ) {

                $collection[] = [
                    'key'   => $service->id,
                    'title' => $service->service,
                    'children' => $this->manageChildTree($service->childs),
                ];

            }else{

                $collection[] = [
                    'key' => $service->id,
                    'title' => $service->service,
                ];

            }

        }
        

        return $this->dataResponse( $collection );
    }

    // Private function 

    private function manageChild( $children ) {
        
        $result = [];

        foreach( $children as $child) {
            if( count($child->childs) ){
                $result[] = $child;
                $this->manageChild($child->childs);
            }else{
                $result[] =[
                    'id' => $child->id,
                    'jasa' => $child->service,
                    'harga' => $child->price,
                    'harga_dihitung' => $child->price_as_off
                ];
            }
        }

        return $result;

    }

    private function manageChildTree( $children ) {
        $result = [];

        foreach( $children as $child) {
            if( count($child->childs) ){
                $result[] = $child;
                $this->manageChild($child->childs);
            }else{
                $result[] =[
                    'key' => $child->id,
                    'title' => $child->service,
                ];
            }
        }

        return $result;

    }

    private function deleteChild( $children ) {
        foreach( $children as $child) {
            if( count($child->childs) ){
                $this->deleteChild($child->childs);
                $child->delete();
            }else{
                $child->delete();
            }
        }

    }

}
