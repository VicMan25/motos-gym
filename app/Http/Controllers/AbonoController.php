<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Abono;
use App\Models\Venta;
use App\Models\Motocicleta;
use Illuminate\Support\Facades\DB;

class AbonoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'venta_id'   => 'required|exists:ventas,id',
            'tipo_abono' => 'required|in:efectivo,moto',
        ]);

        if ($request->tipo_abono === 'moto') {
            $request->validate([
                'moto_marca'  => 'required|string|max:100',
                'moto_modelo' => 'required|string|max:100',
                'moto_anio'   => 'required|integer|min:1990|max:' . (date('Y') + 1),
                'moto_tipo'   => 'required|string|max:100',
                'moto_estado' => 'required|in:nueva,usada',
                'moto_valor'  => 'required',
            ]);
        } else {
            $request->validate(['monto' => 'required']);
        }

        return DB::transaction(function () use ($request) {
            $venta = Venta::lockForUpdate()->findOrFail($request->venta_id);

            if ($venta->saldo <= 0) {
                return back()->with('error', 'Esta venta ya no tiene saldo pendiente.');
            }

            if ($request->tipo_abono === 'moto') {
                $valor = (int) str_replace('.', '', $request->moto_valor);

                if ($valor <= 0) {
                    return back()->with('error', 'El valor de la moto debe ser mayor a cero.');
                }
                if ($valor > $venta->saldo) {
                    return back()->with('error',
                        'El valor de la moto ($' . number_format($valor, 0, ',', '.') .
                        ') supera el saldo pendiente ($' . number_format($venta->saldo, 0, ',', '.') . ').'
                    );
                }

                $moto = Motocicleta::create([
                    'marca'      => $request->moto_marca,
                    'modelo'     => $request->moto_modelo,
                    'anio'       => $request->moto_anio,
                    'tipo'       => $request->moto_tipo,
                    'estado'     => $request->moto_estado,
                    'precio'     => $valor,
                    'disponible' => true,
                ]);

                Abono::create([
                    'venta_id'       => $venta->id,
                    'monto'          => $valor,
                    'fecha'          => now(),
                    'tipo'           => 'moto',
                    'motocicleta_id' => $moto->id,
                ]);

                $venta->saldo -= $valor;
                $venta->save();

                return back()->with('success',
                    'Abono registrado. La moto ' . $moto->marca . ' ' . $moto->modelo . ' ingresó al inventario.'
                );
            }

            $monto = (int) str_replace('.', '', $request->monto);

            if ($monto <= 0) {
                return back()->with('error', 'El monto debe ser mayor a cero.');
            }
            if ($monto > $venta->saldo) {
                return back()->with('error', 'El abono no puede ser mayor al saldo pendiente.');
            }

            Abono::create([
                'venta_id' => $venta->id,
                'monto'    => $monto,
                'fecha'    => now(),
                'tipo'     => 'efectivo',
            ]);

            $venta->saldo -= $monto;
            $venta->save();

            return back()->with('success', 'Abono registrado correctamente.');
        });
    }
}
