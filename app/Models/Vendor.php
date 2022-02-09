<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Ramsey\Uuid\Uuid;

class Vendor extends Model
{
    use HasFactory, SoftDeletes,
        customModelHelper;

    protected $fillable = ['name' , 'user_id' , 'address', 'uuid'];
    
    // Relation Model

    public function contacts() {
      return $this->morphMany( Contact::class , 'contactable' );
    }

    public function services() {
      return $this->hasMany( ServiceVendor::class );
    }

    public function status() {
      return $this->belongsTo(Status::class);
    }

    public function user() {
      return $this->belongsTo(User::class);
    }

    public function timelines() {
      return $this->morphMany(Timeline::class , 'timelineable');
    }
    
    public function getRouteKeyName()
    {
        return "uuid";
    }

    public static function boot() {
      parent::boot();
      static::creating(function ($model) {
        $model->uuid = Uuid::uuid4()->toString();
      });

    }

    // Spatie Helper Searchable model
     
    public function getSearchResult(): SearchResult {

      return new SearchResult(
        $this,
        $this->name,
        '/' . $this->id
      );

    } 

}
