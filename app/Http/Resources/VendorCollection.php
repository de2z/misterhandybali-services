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
              'id'        => $val->uuid,
              'nama'      => $val->name,
              'alamat'    => $val->address,
              'status'    => $val->timelines()->latest()->first()->status->status ?? null,
              'kontak'    => collect($val->contacts)->groupBy('type')->map( function ($val){
                return $val[0]->contact;
              }),
              'jasa'      => collect($val->services)->map(function ($v) {
                return $v->service->service;
              })
            ];
          })
        ];

        if( $this->checkpagination() ){

          $collection['pagination'] = $this->pagination($this);

        }

        return $collection;
    }
}
