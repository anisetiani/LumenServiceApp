<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = array('title', 'author', 'publisher', 'isbn', 'year', 'price', 'stock');

    // untuk melakukan update field created_at dan updated_at secara otomatis
    public $timestamps = true;
}