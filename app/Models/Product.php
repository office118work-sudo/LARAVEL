<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class product extends Model
{
   protected $fillable = ['name', 'price', 'user_id'];

    // Product belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}

