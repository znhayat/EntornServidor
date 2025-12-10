<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TMDbService;
use App\Models\Movie;
use App\Models\Actor;
use App\Models\Cast;

class ImportTMDbMovies extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tmdb:import {pages=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Importa películas y actores de TMDb';

    /**
     * Execute the console command.
     */

    public function __construct(protected TMDbService $tmdb)
    {
        parent::__construct();
    }
    
    public function handle()
    {
        $pages = $this->argument('pages');

        for ($i = 1; $i <= $pages; $i++) {
            $movies = $this->tmdb->getPopularMovies($i);

            foreach ($movies as $data) {
                $details = $this->tmdb->getMovieDetails($data['id']);
                
                // Crear películas
                $movie = Movie::updateOrCreate(
                    [
                        'tmdb_id' => $details['id'],
                    ],
                    [
                        'title' => $details['title'],
                        'overview' => $details['overview'],
                        'release_date' => $details['release_date'] ?? null,
                        'poster_path' => $details['poster_path'] ?? null, 
                    ]
                );

                // Añadir actores
                if (isset($details['credits']['cast'])) {
                    foreach ($details['credits']['cast'] as $cast) {
                        $cast = Cast::firstOrCreate(
                            [
                                'tmdb_id' => $cast['id'],
                            ],
                            [
                                'name' => $cast['name'],
                                'surname' => '', // separación pendiente
                            ]
                        );  
                        
                        $movie->casts()->syncWithoutDetaching([
                            $cast->id => ['character' => $cast['character'] ?? '']
                        ]);
                    }
                }
                
                $this->info("Importada: {$movie->title}");
            }
        }
        $this->info("Importación completada!");
    }
}