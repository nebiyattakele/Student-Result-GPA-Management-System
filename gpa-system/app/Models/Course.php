<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
 protected $fillable = ['course_name', 'credit_hour', 'student_id'];
   public function result()
{
    return $this->hasOne(Result::class);
}

   public function student()
{
    return $this->belongsTo(Student::class);
}
 //
}
