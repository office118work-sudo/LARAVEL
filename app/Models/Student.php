<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Subject;


class Student extends Model
{
    protected $fillable = ['name','subject_id'];


public function subject()
{
    return $this->belongsTo(Subject::class);
}


}
