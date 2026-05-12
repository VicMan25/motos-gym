<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Abono;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $fechaInicio = $request->get('fecha_inicio', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $fechaFin    = $request->get('fecha_fin',    Carbon::now()->endOfMonth()->format('Y-m-d'));

        $ventas = Venta::with(['cliente', 'motocicleta', 'abonos'])
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->orderBy('fecha', 'desc')
            ->get();

        $totalVentas      = $ventas->count();
        $ingresoContado   = $ventas->where('tipo_pago', 'contado')->sum('precio');
        $ingresoCredito   = $ventas->where('tipo_pago', 'credito')->sum('precio');
        $totalIngreso     = $ingresoContado + $ingresoCredito;
        $saldoPendiente   = $ventas->sum('saldo');

        $abonosEnPeriodo  = Abono::whereBetween('fecha', [$fechaInicio, $fechaFin])->sum('monto');

        $ventasPorDia = $ventas->groupBy(function ($v) {
            return Carbon::parse($v->fecha)->format('d/m/Y');
        })->map->count();

        return view('reportes.index', compact(
            'ventas', 'fechaInicio', 'fechaFin',
            'totalVentas', 'ingresoContado', 'ingresoCredito',
            'totalIngreso', 'saldoPendiente', 'abonosEnPeriodo',
            'ventasPorDia'
        ));
    }
}
