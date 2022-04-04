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
          'name'      => $this->name,
          'phone'     => $this->vendor->phone,
          'email'     => $this->vendor->email,
          'aktif'     => $this->vendor->is_active,
          'service'   => collect($this->vendor->services()->get())->map(function ($service) {
            return $service->service;
          })
        ];
    }
}
