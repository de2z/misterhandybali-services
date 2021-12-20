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
              'status'    => $val->status->status,
              'alamat'    => $val->address,
            ];
          })
        ];

        if( $this->checkpagination() ){

          $collection['pagination'] = $this->pagination($this);

        }

        return $collection;
    }
}
