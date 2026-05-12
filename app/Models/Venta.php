<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = [
    'cliente_id',
    'motocicleta_id',
    'precio',
    'fecha',
    'tipo_pago',
    'saldo'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function motocicleta()
    {
        return $this->belongsTo(Motocicleta::class);
    }

    public function abonos()
{
    return $this->hasMany(Abono::class);
}
}