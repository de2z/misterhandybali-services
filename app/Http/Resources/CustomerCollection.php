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
          'data'  => $this->resource->map(function ($val) use ($request) {
            return [
              'id'  => $val->id,
              'name' => $val->name,
              'alamat' => $val->address,
              'createdAt' => $val->created_at,
              'updatedAt' => $val->updated_at,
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
