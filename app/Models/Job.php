<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use App\Http\Traits\GeneratorId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory,
        customModelHelper,
        GeneratorId,
        SoftDeletes;

    protected $fillable = ['customer_id' , 'service_id' , 'location' ,'description' , 'analysis' , 'denied_description'];
    public $incrementing = false;

    // Relation

    public function customer() {
      return $this->hasOne(Customer::class , 'id' , 'customer_id');
    }

    public static function boot() {
      parent::boot();
      self::creating(function ($model) {
        
        $model->job_code = GeneratorId::generateId([
          'table'   => 'jobs',
          'length'  => 14,
          'prefix'  => 'JOB-' . date('mdih'),
          'field'   => 'id',
          'reset_on_prefix_change' => true,
        ]);

      });
    }

}
