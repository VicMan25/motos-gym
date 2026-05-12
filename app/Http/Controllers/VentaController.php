<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use App\Models\Cliente;
use App\Models\Motocicleta;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
        'cliente_id' => 'required|exists:clientes,id',
        'motocicleta_id' => 'required|exists:motocicletas,id',
        'fecha' => 'required|date',
        'precio' => 'required',
        'tipo_pago' => 'required|in:contado,credito',
    ]);

    $data = $request->all();

    // 🔍 VALIDAR DISPONIBILIDAD ANTES DE TODO
    $moto = Motocicleta::find($request->motocicleta_id);

    if (!$moto->disponible) {
        return back()->with('error', 'Esta motocicleta ya fue vendida');
    }

    // limpiar precio
    $precio = (int) str_replace('.', '', $data['precio']);
    $data['precio'] = $precio;

    if ($data['tipo_pago'] == 'credito') {

        $abono = (int) str_replace('.', '', $request->abono ?? 0);

        if ($abono > $precio) {
            return back()->with('error', 'El abono no puede ser mayor al precio');
        }

        $data['saldo'] = $precio - $abono;

    } else {
        $data['saldo'] = 0;
    }

    // 💾 GUARDAR VENTA
    $venta = Venta::create($data);

    // 🔒 MARCAR MOTO COMO VENDIDA
    $moto->disponible = false;
    $moto->save();

    // 💰 ABONO INICIAL
    if ($data['tipo_pago'] == 'credito' && $request->abono) {

        Abono::create([
            'venta_id' => $venta->id,
            'monto' => (int) str_replace('.', '', $request->abono),
            'fecha' => now(),
        ]);
    }

    return redirect('/ventas')->with('success', 'Venta registrada correctamente');
}

    // ELIMINAR
    public function destroy(Venta $venta)
    {
        $venta->delete();

        return redirect('/ventas')->with('success', 'Venta eliminada correctamente');
    }
}
