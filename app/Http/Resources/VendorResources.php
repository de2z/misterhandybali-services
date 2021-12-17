<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VendorResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
          'id'        => $this->id,
          'nama'      => $this->name,
          'aktif'     => $this->is_active,
          'jasa'      => collect($this->services)->map(function($val) {
            return ['id' => $val->service->id , 'jasa' => $val->service->name];
          }),
          'kontak'    => collect($this->contacts)->groupBy('type')->map( function ($val){
            return $val[0]->contact;
          }),

        ];
    }
}
