<?php

namespace App\Http\Controllers;

use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\JobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    
    use useResponse,
        ControllerHelper;

    public function index (Request $request) {

        $service = new JobService();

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
                    'name' => $service->name,
                    'childs' => $this->manageChild($service->childs),
                ];

            }else{

                $collection[] = $service;

            }

        }
        

        return $this->dataResponse( $collection );

    }

    public function store (Request $request) {

        $request->validate([
            'name' => 'required',
            'parent_id' => 'nullable',
            'per' => 'nullable',
            'price_as_off' => 'nullable',
            'description' => 'nullable',
        ]);

        $create = JobService::create($request->all());
        
        if( !$create ) {
            return $this->errorResponse( 'Server Error !' , 500);
        }

        return $this->successResponse();

    }

    public function update (Request $request, JobService $service) {

        return $this
            ->modelUpdateHasChanged( $service, $request);

    }

    public function destroy (JobService $service) {
        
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

    // Private function 

    private function manageChild( $children ) {
        
        $result = [];

        foreach( $children as $child) {
            if( count($child->childs) ){
                $result[] = $child;
                $this->manageChild($child->childs);
            }else{
                $result[] = $child;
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
