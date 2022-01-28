<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes,
        customModelHelper;

    protected $fillable = ['name' , 'status_id' , 'address'];
    
    // Relation Model

    public function contacts() {
      return $this->morphMany( Contact::class , 'contactable' );
    }

    public function services() {
      return $this->hasMany( VendorService::class );
    }

    public function status() {
      return $this->belongsTo(Status::class);
    }

    public function user() {
      return $this->belongsTo(User::class);
    }
    
    public function getRouteKeyName()
    {
        return "uuid";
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
