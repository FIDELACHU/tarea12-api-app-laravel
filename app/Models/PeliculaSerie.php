<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeliculaSerie extends Model
{
    protected $fillable = [
        'nombre',
        'clasificacion',
        'fecha_lanzamiento',
        'reseña',
        'temporada',
    ];

    public function personajes() {
        return $this->hasMany(Personaje::class);
    }

}
