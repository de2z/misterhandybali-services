<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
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
            'id' => $this->id,
            'jasa' => $this->service,
            'harga' => $this->price,
            'harga_dihitung' => $this->price_as_off,
            'kategori' => $this->category_id,
            'keterangan' => $this->description,
        ];
    }
}
