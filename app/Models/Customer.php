<?php

namespace App\Models;

use App\Http\Traits\customModelHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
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

}
