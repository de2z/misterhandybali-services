<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use HasFactory,
        SoftDeletes,
        customModelHelper;
    
    protected $table = 'staffs';

    protected $fillable = ['name' , 'address'];
    
    // Relation Model

    public function contacts() {
      return $this->morphMany( Contact::class , 'contactable' );
    }

}
