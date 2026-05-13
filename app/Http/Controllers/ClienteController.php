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
            'nombre'    => 'required|string|max:255',
            'cedula'    => 'required|string|max:20|unique:clientes,cedula',
            'telefono'  => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
        ], [
            'cedula.unique' => 'Ya existe un cliente registrado con esa cédula.',
        ]);

        Cliente::create($request->only('nombre', 'cedula', 'telefono', 'direccion'));

        return redirect('/clientes')->with('success', 'Cliente registrado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre'    => 'required|string|max:255',
            'cedula'    => 'required|string|max:20|unique:clientes,cedula,' . $cliente->id,
            'telefono'  => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
        ], [
            'cedula.unique' => 'Ya existe otro cliente registrado con esa cédula.',
        ]);

        $cliente->update($request->only('nombre', 'cedula', 'telefono', 'direccion'));

        return redirect('/clientes')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect('/clientes')->with('success', 'Cliente eliminado.');
    }
}