<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory,
        customModelHelper;

    
    protected $fillable = ['service' , 'parent_id' , 'price_as_off' , 'price' , 'description'];

    protected $hidden = ['created_at' , 'updated_at'];

    // Relation

    public function childs () {
        return $this->hasMany(Service::class , 'parent_id' , 'id');
    }
}
