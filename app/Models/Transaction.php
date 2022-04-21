<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Transaction extends Model implements Searchable
{
    use HasFactory;

    public $timestamps = false; 
    
    protected $fillable = ['transaction_date' , 'payment_proof' , 'amount' , 'job_code', 'description'];

    public function job() {
        return $this->belongsTo(Job::class , 'job_code' , 'code');
    }
    
    public function getSearchResult(): SearchResult
    {
      return new SearchResult(
        $this,
        'transaction',
      );
    }

}
