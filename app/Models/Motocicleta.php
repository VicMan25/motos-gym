<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motocicleta extends Model
{
    protected $fillable = [
        'marca',
        'modelo',
        'anio',
        'tipo',
        'estado',
        'precio',
        'imagen',
        'disponible',
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'precio'     => 'integer',
        'anio'       => 'integer',
    ];

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function imagenes()
    {
        return $this->hasMany(MotoImagen::class);
    }
}
