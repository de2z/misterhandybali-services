<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Searchable\Searchable;

class Vendor extends Model implements Searchable
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['email' , 'phone' , 'user_id'];

    public function user() {
      return $this->belongsTo(User::class);
    }

    public function services() {
        return $this->belongsToMany(Service::class);
    }

    public function schedules() {
      return $this->belongsToMany(Schedule::class);
    }
    
    public function address() {
      return $this->hasOne(VendorAddress::class);
    }

    public function getSearchResult(): \Spatie\Searchable\SearchResult
    {
      return new \Spatie\Searchable\SearchResult(
        $this,
        $this->user->name,
        "/vendor/".$this->id
      );
    }

}
