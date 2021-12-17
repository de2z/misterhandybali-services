<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Vendor extends Model
{
    use HasFactory, 
        customModelHelper;

    protected $fillable = ['name' , 'is_active'];
    
    // Relation Model

    public function contacts() {
      return $this->morphMany( Contact::class , 'contactable' );
    }

    public function services() {
      return $this->hasMany( VendorService::class );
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
