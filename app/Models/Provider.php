<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Provider extends Model
{
    use HasFactory;
    
    // Afegir 'logo_url' si la taula el té
    protected $fillable = ['name', 'logo_url'];

    public function movies()
    {
        return $this->belongsToMany(Movie::class, 'movie_provider');
    }
}