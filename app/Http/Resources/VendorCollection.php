<?php

namespace App\Http\Resources;

use App\Http\Traits\usePagination;
use Illuminate\Http\Resources\Json\ResourceCollection;

class VendorCollection extends ResourceCollection
{
  use usePagination;
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $collection = [
          'data'  => $this->resource->map(function ($val) {
            return [
              'id'        => $val->id,
              'nama'      => $val->name,
              'createdAt' => $val->created_at,
              'updatedAt' => $val->updated_at,
              'aktif'     => $val->is_active,
              'jasa'      => collect($val->services)->map(function($val) {
                return $val->service->name;
              }),
              'kontak'    => collect($val->contacts)->groupBy('type')->map( function ($val){
                return $val[0]->contact;
              }),
    
            ];
          })
        ];

        if( $this->checkpagination() ){

          $collection['pagination'] = [
            'nextUrl'   => $this->nextPageUrl(),
            'prevUrl'   => $this->previousPageUrl(),
            'current'   => $this->currentPage(),
            'total'     => $this->total(),
            'lastPage'  => $this->lastPage(),
            'hasPage'   => $this->hasPages(),
          ];

        }

        return $collection;
    }
}
