<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AccountVendorResource extends JsonResource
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
            'name' => $this->vendor->name,
            'address' => $this->vendor->address,
            'contacts' => collect($this->vendor->contacts)->groupBy('type')->map( function ($val){
                return $val[0]->contact;
            })
        ];
    }
}
