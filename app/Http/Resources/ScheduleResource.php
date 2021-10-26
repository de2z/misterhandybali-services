<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleResource extends JsonResource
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
          'kode'      => $this->schedule_code,
          'pekerjaan' => $this->job->job,
          'pelanggan' => $this->job->customer->name,
          'status'    => $this->job->status,
          'deskripsi' => $this->description,
          'mulai'     => $this->start,
          'akhir'     => $this->end,
          'tukang'    => $this->staffs->map(function ($val) {
            return [
              'alamat'  => $val->staff_->address,
              'nama'    => $val->staff_->name,
              'id'      => $val->staff_->id,
              'kontaks' => $val->staff_->contacts
            ];
          }) ?? [],
          'key'       => [
            'pelanggan' => $this->job->customer->id,
            'job'       => $this->job_code,
          ]
        ];
    }
}
