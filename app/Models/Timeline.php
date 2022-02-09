<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timeline extends Model
{
    use HasFactory;

    protected $fillable = ['status_id' , 'description' , 'timelineable_id' , 'timelineable_type'];

    public function timelineable() {
      return $this->morphTo();
    }

    public function status() {
      return $this->belongsTo(Status::class);
    }

}
