<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->get('search');
        $clientes = Cliente::with([
            'ventas' => fn ($q) => $q->where('saldo', '>', 0)->with('motocicleta'),
        ])->when($search, function ($q) use ($search) {
            $q->where('nombre', 'like', "%{$search}%")
              ->orWhere('cedula', 'like', "%{$search}%")
              ->orWhere('telefono', 'like', "%{$search}%");
        })->orderBy('nombre')->get();

        return view('clientes.index', compact('clientes', 'search'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'cedula' => 'required',
            'telefono' => 'required',
            'direccion' => 'required'
        ]);

        Cliente::create($request->all());

        return redirect('/clientes');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required',
            'cedula' => 'required',
            'telefono' => 'required',
            'direccion' => 'required'
        ]);

        $cliente->update($request->all());

        return redirect('/clientes');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect('/clientes');
    }
}