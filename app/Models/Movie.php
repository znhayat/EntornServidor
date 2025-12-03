<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'synopsis',
        'release_date',
        'poster_url',
    ];
    
    // SENSE relacions de moment
}