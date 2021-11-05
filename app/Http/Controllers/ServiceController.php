<?php

namespace App\Http\Controllers;

use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\JobService;
use Illuminate\Http\Request;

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
            
            $collection[$service->name][] = $service;

            if( count($service->childs) ) {
                $collection[$service->name] = [
                    $this->manageChild($service->childs)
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
                return $this->manageChild($child->childs);
            }else{
                $result[] = $child;
            }
        }

        return $result;

    }

}
