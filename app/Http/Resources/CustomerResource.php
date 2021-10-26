<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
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
          'nama'      => $this->name,
          'alamat'    => $this->address,
          'createdAt' => $this->created_at,
          'updatedAt' => $this->updated_at,
          'kontak'    => $this->contacts ? 
            $this->contacts->map(function ($contact) {
              return [
                $contact->type => $contact->contact,
                'verified' => $contact->verified
              ];
            }) : []
        ];
    }
}
