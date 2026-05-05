<?php

namespace App\Http\Controllers;

use App\Models\Personaje;
use Illuminate\Http\Request;

class PersonajeController extends Controller
{
    public function index() {
        return response()->json(Personaje::all());
    }

    public function create() {}

    public function store(Request $request)
    {
        $personaje = Personaje::create($request->all());   
        return response()->json($personaje, 201);
    }

    public function show($id) {
        return response()->json(Personaje::findOrFail($id));
    }

    public function edit(Personaje $personaje) {}

    public function update(Request $request, $id) {
        $personaje = Personaje::findOrFail($id);
        $personaje->update($request->all());
        return response()->json($personaje);
    }

    public function destroy(Personaje $personaje) {
        Personaje::destroy($id);
        return response()->json(null, 204);
    }
}
