<?php

namespace App\Http\Controllers;

use App\Models\PeliculaSerie;
use Illuminate\Http\Request;

class PeliculaSerieController extends Controller
{
// GET /api/peliculas-series
    public function index() {
        return response()->json(PeliculaSerie::all());
    }
//
    public function create() {}

// POST
    public function store(Request $request) {
        $pelicula = PeliculaSerie::create($request->all());    //para que se guarde en phpmyadmin
        return response()->json($pelicula, 201);   //para el postman
    }

// GET /{id}
    public function show($id)
    {
        return response()->json(PeliculaSerie::findOrFail($id));
    }

    public function edit(PeliculaSerie $peliculaSerie) {}

// PUT /{id}
    public function update(Request $request, $id) {
        $pelicula = PeliculaSerie::findOrFail($id);
        $pelicula->update($request->all());
        return response()->json($pelicula);
    }

// DELETE {id}
    public function destroy(PeliculaSerie $peliculaSerie) {
        PeliculaSerie::destroy($id);
        return response()->json(null, 204);
    }
}
