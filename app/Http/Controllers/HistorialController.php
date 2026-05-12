<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use App\Models\Cliente;
use Illuminate\Http\Request;

class HistorialController extends Controller
{
    public function index(Request $request)
    {
        $query = Abono::with(['venta.cliente', 'venta.motocicleta', 'motocicleta'])
            ->orderBy('fecha', 'desc');

        if ($request->filled('cliente')) {
            $query->whereHas('venta.cliente', function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->cliente . '%');
            });
        }

        if ($request->filled('fecha_inicio')) {
            $query->where('fecha', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->where('fecha', '<=', $request->fecha_fin);
        }

        $abonos      = $query->get();
        $totalAbonos = $abonos->sum('monto');
        $clientes    = Cliente::orderBy('nombre')->get();

        return view('historial.index', compact('abonos', 'totalAbonos', 'clientes'));
    }
}
