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
        'tmdb_id',
    ];


    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'genre_movie');
    }
    
    public function casts()
    {
        return $this->belongsToMany(Cast::class, 'cast_movie')
                    ->withPivot('role')
                    ->withTimestamps();
    }
}