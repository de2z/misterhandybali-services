<?php

namespace App\Http\Resources;

use App\Http\Traits\usePagination;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CustomerCollection extends ResourceCollection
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
              'id'  => $val->uuid,
              'nama' => $val->name,
              'alamat' => $val->address,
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
