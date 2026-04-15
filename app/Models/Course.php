<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name'];
    // function
    public function students()
    {
        return $this->belongsToMany(student::class);
    }
}
