<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['start' , 'job_code' , 'end' , 'description'];

    public function vendors() {
      return $this->belongsToMany(Vendor::class);
    }

    public function job() {
      return $this->belongsTo(Job::class , 'job_code' , 'code');
    }

}
