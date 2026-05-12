<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotoImagen extends Model
{
    protected $table = 'motocicleta_imagenes';

    protected $fillable = ['motocicleta_id', 'imagen'];

    public function motocicleta()
    {
        return $this->belongsTo(Motocicleta::class);
    }
}
