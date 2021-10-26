<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffSchedule extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable = ['staff' , 'schedule'];

    public $timestamps = false;

    // Relation

    public function staff_() {
      return $this->hasOne(Staff::class , 'id' , 'staff');
    }

}
