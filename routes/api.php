<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Ruta de prova
Route::get('/test', function () {
    return response()->json([
        'message' => 'API del MovieManager funciona!',
        'timestamp' => now()->format('Y-m-d H:i:s'),
        'endpoints' => [
            'movies' => '/api/movies',
            'series' => '/api/series',
            'casts' => '/api/casts',
            'genres' => '/api/genres',
            'providers' => '/api/providers'
        ]
    ]);
});

// Movies
Route::get('/movies', function () {
    try {
        $movies = App\Models\Movie::select('id', 'title', 'synopsis')->get();
        return response()->json([
            'success' => true,
            'count' => $movies->count(),
            'data' => $movies
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});

// Series
Route::get('/series', function () {
    try {
        $series = App\Models\Serie::select('id', 'title', 'seasons')->get();
        return response()->json([
            'success' => true,
            'count' => $series->count(),
            'data' => $series
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});

// Casts
Route::get('/casts', function () {
    try {
        $casts = App\Models\Cast::select('id', 'name')->get();
        return response()->json([
            'success' => true,
            'count' => $casts->count(),
            'data' => $casts
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});

// Genres
Route::get('/genres', function () {
    try {
        $genres = App\Models\Genre::select('id', 'name')->get();
        return response()->json([
            'success' => true,
            'count' => $genres->count(),
            'data' => $genres
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});

// Providers
Route::get('/providers', function () {
    try {
        $providers = App\Models\Provider::select('id', 'name')->get();
        return response()->json([
            'success' => true,
            'count' => $providers->count(),
            'data' => $providers
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});