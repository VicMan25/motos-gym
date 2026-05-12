<?php

namespace App\Http\Controllers;

use App\Models\Motocicleta;
use App\Models\MotoImagen;
use App\Models\Venta;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MotocicletaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $estado = $request->get('estado');

        $motos = Motocicleta::with('imagenes')
            ->when($search, function ($q) use ($search) {
                $q->where('marca', 'like', "%{$search}%")
                  ->orWhere('modelo', 'like', "%{$search}%")
                  ->orWhere('tipo', 'like', "%{$search}%");
            })->when($estado !== null && $estado !== '', function ($q) use ($estado) {
                $q->where('disponible', (bool) $estado);
            })->orderBy('created_at', 'desc')->get();

        $totalMotos  = Motocicleta::count();
        $inicioMes   = Carbon::now()->startOfMonth();
        $finMes      = Carbon::now()->endOfMonth();
        $entradasMes = Motocicleta::whereBetween('created_at', [$inicioMes, $finMes])->count();
        $salidasMes  = Venta::whereBetween('fecha', [$inicioMes, $finMes])->count();

        return view('motocicletas.index', compact('motos', 'totalMotos', 'entradasMes', 'salidasMes', 'search', 'estado'));
    }

    public function create()
    {
        return view('motocicletas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'marca'      => 'required',
            'modelo'     => 'required',
            'anio'       => 'required|numeric',
            'tipo'       => 'required',
            'estado'     => 'required',
            'precio'     => 'required',
            'imagenes'   => 'nullable|array',
            'imagenes.*' => 'image|max:2048',
        ]);

        $data           = $request->except(['imagenes', '_token']);
        $data['precio'] = str_replace('.', '', $data['precio']);

        $motocicleta = Motocicleta::create($data);

        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $key => $file) {
                $nombre = time() . '_' . $key . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/motos'), $nombre);
                $motocicleta->imagenes()->create(['imagen' => $nombre]);
            }
        }

        return redirect('/motocicletas')->with('success', 'Motocicleta registrada correctamente');
    }

    public function edit(Motocicleta $motocicleta)
    {
        $motocicleta->load('imagenes');
        return view('motocicletas.edit', ['moto' => $motocicleta]);
    }

    public function update(Request $request, Motocicleta $motocicleta)
    {
        $request->validate([
            'marca'      => 'required',
            'modelo'     => 'required',
            'anio'       => 'required|numeric',
            'tipo'       => 'required',
            'estado'     => 'required',
            'precio'     => 'required',
            'imagenes'   => 'nullable|array',
            'imagenes.*' => 'image|max:2048',
        ]);

        $data           = $request->except(['imagenes', '_token', '_method']);
        $data['precio'] = str_replace('.', '', $data['precio']);

        $motocicleta->update($data);

        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $key => $file) {
                $nombre = time() . '_' . $key . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/motos'), $nombre);
                $motocicleta->imagenes()->create(['imagen' => $nombre]);
            }
        }

        return redirect('/motocicletas')->with('success', 'Motocicleta actualizada');
    }

    public function destroy(Motocicleta $motocicleta)
    {
        if ($motocicleta->imagen) {
            $ruta = public_path('images/motos/' . $motocicleta->imagen);
            if (file_exists($ruta)) unlink($ruta);
        }

        foreach ($motocicleta->imagenes as $img) {
            $ruta = public_path('images/motos/' . $img->imagen);
            if (file_exists($ruta)) unlink($ruta);
        }

        $motocicleta->delete();

        return redirect('/motocicletas')->with('success', 'Motocicleta eliminada');
    }

    public function destroyImagen(Motocicleta $motocicleta, MotoImagen $motoImagen)
    {
        $ruta = public_path('images/motos/' . $motoImagen->imagen);
        if (file_exists($ruta)) unlink($ruta);
        $motoImagen->delete();

        return redirect()->back()->with('success', 'Foto eliminada');
    }

    public function destroyImagenPrincipal(Motocicleta $motocicleta)
    {
        if ($motocicleta->imagen) {
            $ruta = public_path('images/motos/' . $motocicleta->imagen);
            if (file_exists($ruta)) unlink($ruta);
            $motocicleta->update(['imagen' => null]);
        }

        return redirect()->back()->with('success', 'Foto eliminada');
    }
}
