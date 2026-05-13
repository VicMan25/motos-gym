<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use App\Models\Cliente;
use App\Models\Motocicleta;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    // LISTADO + INDICADORES
    public function index()
    {
        $ventas = Venta::with(['cliente', 'motocicleta', 'abonos.motocicleta'])->get();

        $inicioMes = Carbon::now()->startOfMonth();
        $finMes = Carbon::now()->endOfMonth();

        $ventasMes = Venta::whereBetween('fecha', [$inicioMes, $finMes])->count();

        // Ventas de contado del mes
        $ingresosContado = Venta::where('tipo_pago', 'contado')
            ->whereBetween('fecha', [$inicioMes, $finMes])
            ->sum('precio');

        // Abonos del mes
        $ingresosAbonos = Abono::whereBetween('fecha', [$inicioMes, $finMes])
            ->sum('monto');

        // Total ingresos reales
        $ingresosMes = $ingresosContado + $ingresosAbonos;

        $deudores = Venta::with('cliente')
            ->where('saldo', '>', 0)
            ->get();

        return view('ventas.index', compact(
            'ventas',
            'ventasMes',
            'ingresosMes',
            'deudores'
        ));
    }

    // FORMULARIO CREAR
    public function create()
    {
        $clientes = Cliente::all();

        $motocicletas = Motocicleta::where('disponible', true)->get();

        return view('ventas.create', compact('clientes', 'motocicletas'));
    }

    // GUARDAR VENTA
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id'     => 'required|exists:clientes,id',
            'motocicleta_id' => 'required|exists:motocicletas,id',
            'fecha'          => 'required|date',
            'precio'         => 'required',
            'tipo_pago'      => 'required|in:contado,credito',
        ]);

        $precio    = (int) str_replace('.', '', $request->precio);
        $tipoAbono = $request->tipo_abono ?? 'efectivo';

        if ($request->tipo_pago === 'credito' && $tipoAbono === 'moto') {
            $request->validate([
                'moto_marca'  => 'required|string|max:100',
                'moto_modelo' => 'required|string|max:100',
                'moto_anio'   => 'required|integer|min:1990|max:' . (date('Y') + 1),
                'moto_tipo'   => 'required|string|max:100',
                'moto_estado' => 'required|in:nueva,usada',
                'moto_valor'  => 'required',
            ]);
        }

        return DB::transaction(function () use ($request, $precio, $tipoAbono) {
            $moto = Motocicleta::lockForUpdate()->find($request->motocicleta_id);

            if (!$moto->disponible) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'motocicleta_id' => 'Esta motocicleta ya fue vendida.',
                ]);
            }

            $data = $request->only('cliente_id', 'motocicleta_id', 'fecha', 'tipo_pago');
            $data['precio'] = $precio;

            if ($request->tipo_pago === 'credito') {
                if ($tipoAbono === 'moto') {
                    $valorMoto = (int) str_replace('.', '', $request->moto_valor);

                    if ($valorMoto <= 0) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'moto_valor' => 'El valor de la moto debe ser mayor a cero.',
                        ]);
                    }
                    if ($valorMoto > $precio) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'moto_valor' => 'El valor de la moto no puede superar el precio de venta.',
                        ]);
                    }

                    $data['saldo'] = $precio - $valorMoto;
                } else {
                    $abonoMonto = (int) str_replace('.', '', $request->abono ?? 0);

                    if ($abonoMonto > $precio) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'abono' => 'El abono no puede ser mayor al precio.',
                        ]);
                    }

                    $data['saldo'] = $precio - $abonoMonto;
                }
            } else {
                $data['saldo'] = 0;
            }

            $venta = Venta::create($data);

            $moto->disponible = false;
            $moto->save();

            if ($request->tipo_pago === 'credito') {
                if ($tipoAbono === 'moto') {
                    $valorMoto = (int) str_replace('.', '', $request->moto_valor);

                    $motoRecibida = Motocicleta::create([
                        'marca'      => $request->moto_marca,
                        'modelo'     => $request->moto_modelo,
                        'anio'       => $request->moto_anio,
                        'tipo'       => $request->moto_tipo,
                        'estado'     => $request->moto_estado,
                        'precio'     => $valorMoto,
                        'disponible' => true,
                    ]);

                    Abono::create([
                        'venta_id'       => $venta->id,
                        'monto'          => $valorMoto,
                        'fecha'          => now(),
                        'tipo'           => 'moto',
                        'motocicleta_id' => $motoRecibida->id,
                    ]);
                } elseif ($request->filled('abono')) {
                    Abono::create([
                        'venta_id' => $venta->id,
                        'monto'    => (int) str_replace('.', '', $request->abono),
                        'fecha'    => now(),
                        'tipo'     => 'efectivo',
                    ]);
                }
            }

            return redirect('/ventas')->with('success', 'Venta registrada correctamente');
        });
    }

    // ELIMINAR
    public function destroy(Venta $venta)
    {
        $venta->delete();

        return redirect('/ventas')->with('success', 'Venta eliminada correctamente');
    }
}
