<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Password extends Model
{
   /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'password_resets';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;
}
