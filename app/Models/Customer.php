<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Customer extends Model implements Searchable
{
    use HasFactory, customModelHelper;

    public $timestamps = false;

    protected $fillable = ['email' , 'phone' , 'user_id'];

    public function jobs(){
        return $this->hasMany(Job::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function getSearchResult(): \Spatie\Searchable\SearchResult
    {
      return new SearchResult(
        $this,
        'customer',
      );
    }

}
