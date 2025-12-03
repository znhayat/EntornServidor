<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\SerieController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\CastController;

use App\Models\Cast;

Route::middleware(['auth'])->group(function () {
    Route::resource('movies', MovieController::class);
});
Route::middleware(['auth'])->group(function () {
    Route::resource('series', SerieController::class);
});
Route::middleware(['auth'])->group(function () {
    Route::resource('genres', GenreController::class);
});
Route::middleware(['auth'])->group(function () {
    Route::resource('providers', ProviderController::class);
});
Route::middleware(['auth'])->group(function () {
    Route::resource('casts', CastController::class);
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/admin', function () {
    return 'Panell Admin';
})->middleware('role:admin');

Route::resource('series', SerieController::class)->only([
    'index','show'
]);

Route::middleware('admin')->group(function () {
    Route::resource('series', SerieController::class)->except([
        'index','show'
    ]);
});

require __DIR__.'/auth.php';