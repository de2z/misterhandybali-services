<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffService extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['staff_id' , 'job_service_id'];

    public function service() {
      return $this->belongsTo(JobService::class , 'job_service_id' , 'id');
    }

}
