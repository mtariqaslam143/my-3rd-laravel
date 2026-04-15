<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name'];
    // function
    public function courses()
    {
        return $this->belongsToMany(course::class);
    }
}
