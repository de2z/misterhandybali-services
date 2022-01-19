<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Customer extends Model implements Searchable
{
    use HasFactory,
        customModelHelper, 
        SoftDeletes;

    protected $fillable = ['name' , 'address'];

    protected $hidden = ['id' , 'deleted_at'];
    

    /*
    * Relation Model
    */ 

    public function contacts() {
      return $this->morphMany( Contact::class , 'contactable' );
    }

    public function user() {
      return $this->belongsTo(User::class);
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
