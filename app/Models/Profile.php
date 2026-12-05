<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = ['user_id', 'full_name', 'phone', 'address', 'bio'];

    /** -----Relationship----- */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
}