<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;
    
   protected $fillable = ['name'];

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class,'course_teacher');
    }

}
