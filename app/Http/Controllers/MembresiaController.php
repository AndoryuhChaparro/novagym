<?php

namespace App\Http\Controllers;

use App\Models\Membresia;
use App\Models\Usuario;
use Illuminate\Http\Request;

class MembresiaController extends Controller
{
    public function index()
    {
        $membresias = Membresia::with('usuario')->orderByDesc('Id_membresia')->get();
        $usuarios = Usuario::orderBy('nombre')->get();
        return view('membresias.index', compact('membresias', 'usuarios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'FK_Id_usuario' => ['required', 'integer', 'exists:usuario,Id_usuario'],
            'tipo_membresia' => ['required', 'string', 'max:100'],
        ]);

        Membresia::create($datos);
        return redirect()->route('membresias.index')->with('success', 'Membresía registrada correctamente.');
    }

    public function edit($id)
    {
        $membresia = Membresia::findOrFail($id);
        $usuarios = Usuario::orderBy('nombre')->get();
        return view('membresias.edit', compact('membresia', 'usuarios'));
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'FK_Id_usuario' => ['required', 'integer', 'exists:usuario,Id_usuario'],
            'tipo_membresia' => ['required', 'string', 'max:100'],
        ]);

        $membresia = Membresia::findOrFail($id);
        $membresia->update($datos);
        return redirect()->route('membresias.index')->with('success', 'Membresía actualizada correctamente.');
    }

    public function destroy($id)
    {
        $membresia = Membresia::findOrFail($id);
        $membresia->delete();
        return redirect()->route('membresias.index')->with('success', 'Membresía eliminada.');
    }
}