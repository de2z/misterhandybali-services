<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Job extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable = ['code' , 'description' , 'service_id' , 'customer_id' , 'location'];

    public static function boot() {
        parent::boot();
        self::creating(function ($model) {
            $model->code = Str::uuid();
        });
    }    

    public function services() {
        return $this->hasMany(JobService::class , 'job_code' , 'code');
    }

}
