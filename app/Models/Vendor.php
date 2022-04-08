<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['email' , 'phone' , 'user_id'];

    public function user() {
      return $this->belongsTo(User::class);
    }

    public function services() {
        return $this->belongsToMany(Service::class);
    }

    public function schedules() {
      return $this->belongsToMany(Schedule::class);
    }
    

}
