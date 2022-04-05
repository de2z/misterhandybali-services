<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory, customModelHelper;
    
    public $timestamps = false;

    protected $fillable = ['service'];

    public function childs () {
        return $this->hasMany(Service::class , 'category_id' , 'id');
    }

}
