<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Serie extends Model
{
    protected $fillable = [
        'title',
        'synopsis',
        'seasons',
        'episodes',
        'poster_url',
    ];
    
    // SENSE relacions de moment
}