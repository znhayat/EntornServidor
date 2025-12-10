<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cast extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'birthdate', 'photo', 'tmdb_id'];

    public function movies()
    {
        return $this->belongsToMany(Movie::class, 'cast_movie')
                    ->withPivot('role')
                    ->withTimestamps();
    }
}
