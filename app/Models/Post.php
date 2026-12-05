<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Post -> table_name = posts
    // custome table name :
    // protected $table='table_name'

    // define cloumn name
    protected $fillable = array('title', 'content', 'status', 'user_id');
    public $timestamps = true;

        /** -----Relationship----- */
    /**
     * Get the user for the blog post.
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

        public function comments()
    {
        return $this->hasMany('App\Models\Comment');
    }

}