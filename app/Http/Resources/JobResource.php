<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobResource extends JsonResource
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
          'kode'      => $this->job_code,
          'pekerjaan' => $this->job,
          'pelanggan' => $this->customer->name,
          'status'    => $this->status,
          'analisa'   => $this->analysis,
          'deskripsi' => $this->description,
          'pembatalan'=> $this->denied_description,
          'createdAt' => $this->created_at,
          'updatedAt' => $this->updated_at,
          'key'       => [
            'pelanggan' => $this->client
          ]
        ];
    }
}
