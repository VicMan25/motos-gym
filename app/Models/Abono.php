<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Abono extends Model
{
    protected $fillable = ['venta_id', 'monto', 'fecha', 'tipo', 'motocicleta_id'];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function motocicleta()
    {
        return $this->belongsTo(Motocicleta::class);
    }
}
