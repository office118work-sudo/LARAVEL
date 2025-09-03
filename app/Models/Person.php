<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;

    protected $table = 'persons'; // 👈 force Laravel to use your actual table

    protected $fillable = [
        'name',
        'age',
        'gender',
        'hobbies',
    ];

    protected $casts = [
        'hobbies' => 'array',
    ];
}
