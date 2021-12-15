<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Staff extends Model implements Searchable
{
    use HasFactory,
        SoftDeletes,
        customModelHelper;
    
    protected $table = 'staffs';

    protected $fillable = ['name' , 'is_active'];
    
    // Relation Model

    public function contacts() {
      return $this->morphMany( Contact::class , 'contactable' );
    }

    public function services() {
      return $this->hasMany( StaffService::class );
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
