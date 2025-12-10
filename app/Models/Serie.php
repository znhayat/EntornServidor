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
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'genre_serie');
    }

    
}