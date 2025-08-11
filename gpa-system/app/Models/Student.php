<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
   protected $fillable = [
    'name',
    'email',
    'student_id',
    'department',
    'year',
    'semester',
    'user_id',
];
   public function courses()
{
    return $this->hasMany(\App\Models\Course::class);
}

 // app/Models/Student.php

public function user()
{
    return $this->belongsTo(User::class);
}
public function results()
{
    return $this->hasMany(\App\Models\Result::class);
}

//
}
