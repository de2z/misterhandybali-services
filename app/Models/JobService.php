<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobService extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillabel = ['job_code' , 'service_id'];

}
