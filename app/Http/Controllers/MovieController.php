<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Genre;
use App\Models\Provider;
use App\Models\Cast;


use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //app/Http/Controllers/MovieController.php
    public function index()
    {
       // Prova sense relacions primer
        $movies = Movie::paginate(10);
        
        return view('movies.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genres = Genre::all();
        $providers = Provider::all();
        $casts = Cast::all();

        return view('movies.create', compact('genres', 'providers', 'casts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'release_date' => 'nullable|date',
            'poster_url' => 'nullable|url',
        ]);

        // Crear la película
        $movie = Movie::create([
            'title' => $request->title,
            'synopsis' => $request->synopsis,
            'release_date' => $request->release_date,
            'poster_url' => $request->poster_url,
        ]);

        // Sincronizar relaciones (N:M)
        if ($request->has('genre_ids')) {
            $movie->genres()->sync($request->genre_ids);
        }

        if ($request->has('provider_ids')) {
            $movie->providers()->sync($request->provider_ids);
        }

        if ($request->has('cast_ids')) {
            $movie->casts()->sync($request->cast_ids);
        }

        return redirect()->route('movies.index')->with('success', 'Pel·lícula creada correctament.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $movie = Movie::with(['genres', 'providers', 'casts'])->findOrFail($id);
        $genres = Genre::all();
        $providers = Provider::all();
        $casts = Cast::all();

        return view('movies.edit', compact('movie', 'genres', 'providers', 'casts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'release_date' => 'nullable|date',
            'poster_url' => 'nullable|url',
        ]);

        $movie = Movie::findOrFail($id);
        
        $movie->update([
            'title' => $request->title,
            'synopsis' => $request->synopsis,
            'release_date' => $request->release_date,
            'poster_url' => $request->poster_url,
        ]);

        // Sincronizar relaciones
        $movie->genres()->sync($request->genre_ids);
        $movie->providers()->sync($request->provider_ids);
        $movie->casts()->sync($request->cast_ids);

        return redirect()->route('movies.index')->with('success', 'Pel·lícula actualitzada correctament.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $movie = Movie::findOrFail($id);
        $movie->delete();
        return redirect()->route('movies.index');
    }
}
