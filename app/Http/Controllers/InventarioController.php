<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index()
    {
        $items = Inventario::orderByDesc('Id_inventario')->get();
        return view('inventario.index', compact('items'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre_item' => ['required', 'string', 'max:100'],
            'cantidad' => ['required', 'integer', 'min:0'],
            'estado' => ['required', 'string', 'max:50'],
        ]);

        Inventario::create($datos);
        return redirect()->route('inventario.index')->with('success', 'Equipo agregado al inventario.');
    }

    public function edit($id)
    {
        $item = Inventario::findOrFail($id);
        return view('inventario.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'nombre_item' => ['required', 'string', 'max:100'],
            'cantidad' => ['required', 'integer', 'min:0'],
            'estado' => ['required', 'string', 'max:50'],
        ]);

        $item = Inventario::findOrFail($id);
        $item->update($datos);
        return redirect()->route('inventario.index')->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy($id)
    {
        $item = Inventario::findOrFail($id);
        $item->delete();
        return redirect()->route('inventario.index')->with('success', 'Equipo eliminado.');
    }
}