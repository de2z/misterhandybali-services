<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Searchable\Searchable;

class Job extends Model implements Searchable
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable = ['code' , 'description' , 'customer_id' , 'location', 'cancel_denied'];

    public function getRouteKeyName()
    {
      return 'code';
    }

    public static function boot() {
        parent::boot();
        self::creating(function ($model) {
            $model->code = Str::uuid()->toString();
        });
    }    
    
    public function services() {
        return $this->belongsToMany(Service::class, 'job_service' , 'job_code' , 'service_id' , 'code');
    }

    public function timelines() {
      return $this->belongsToMany(Status::class,  'job_status' , 'job_code' , 'status_id' , 'code')
        ->orderByPivot('created_at' , 'DESC')->withTimestamps()->withPivot('description');
    }

    public function customer() {
      return $this->belongsTo(Customer::class);
    }

    public function transaction() {
        return $this->hasOne(Transaction::class , 'job_code' , 'code');
    }
    
    public function schedule() {
      return $this->hasOne(Schedule::class , 'job_code' , 'code');
    }

    // search
    public function getSearchResult(): \Spatie\Searchable\SearchResult
    {
      return new \Spatie\Searchable\SearchResult(
        $this,
        'job',
      );
    }

}
