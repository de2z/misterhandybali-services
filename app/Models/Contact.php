<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = ['type',	'contact',	'verified',	'contactable_id',	'contactable_type'];

    protected $hidden = [
      'auth' , 
      'verified' , 
      'contactable_type' , 
      'contactable_id' , 
      'created_at' , 
      'updated_at'
    ];

    public function contactable() {
      return $this->morphTo();
    }

    public function getRouteKeyName()
    {
        return "contact";
    }

}
