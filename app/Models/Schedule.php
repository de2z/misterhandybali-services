<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use App\Http\Traits\GeneratorId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use HasFactory,
      customModelHelper,
      GeneratorId,
      SoftDeletes;
    
    protected $fillable = ['job_code' , 'start' , 'end' , 'description'];

    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'schedule_code';

    public static function boot() {
      parent::boot();
      self::creating(function ($model) {
        
        $model->schedule_code = GeneratorId::generateId([
          'table'   => 'schedules',
          'length'  => 14,
          'prefix'  => date('ymdih'),
          'field'   => 'schedule_code',
          'reset_on_prefix_change' => true,
        ]);

      });
    }

    // Relation

    public function job() {
      return $this->hasOne(Job::class , 'job_code' , 'job_code');
    }

    public function staffs() {
      return $this->hasMany(StaffSchedule::class , 'schedule' , 'schedule_code');
    }
}
