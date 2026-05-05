<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personaje extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'pelicula_serie_id',
    ];

    public function peliculaSerie() {
        return $this->belongsTo(PeliculaSerie::class);
    }
}
