<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AccountCustomerResource extends JsonResource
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
            'name' => $this->customer->name,
            'address' => $this->customer->address,
            'contacts' => collect($this->customer->contacts)->groupBy('type')->map( function ($val){
                return $val[0]->contact;
            })
        ];
    }
}
