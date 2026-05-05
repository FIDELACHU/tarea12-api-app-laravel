<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeliculaSerieController;
use App\Http\Controllers\PersonajeController;
use App\Models\PeliculaSerie;
use App\Models\Personaje;
use Illuminate\Http\Request;

Route::prefix('api')->group(function () {
     Route::apiResource('peliculas-series', PeliculaSerieController::class);
     Route::apiResource('personajes', PersonajeController::class);
});

Route::get('/', function () {
    return view('welcome');
});