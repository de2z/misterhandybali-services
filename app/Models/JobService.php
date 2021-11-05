<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobService extends Model
{
    use HasFactory,
        customModelHelper;

    
    protected $fillable = ['name' , 'parent_id'];

    protected $hidden = ['parent_id'];

    // Relation

    public function childs () {
        return $this->hasMany(JobService::class , 'parent_id' , 'id');
    }
}
