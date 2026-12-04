<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Usuario;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        $asistencias = Asistencia::with('usuario')->orderByDesc('Id_asistencia')->get();
        $usuarios = Usuario::orderBy('nombre')->get();
        return view('asistencias.index', compact('asistencias', 'usuarios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'FK_Id_usuario' => ['required', 'integer', 'exists:usuario,Id_usuario'],
            'fecha_hora' => ['nullable', 'date'],
        ]);

        $datos['fecha_hora'] = $datos['fecha_hora'] ?? now();
        Asistencia::create($datos);

        return redirect()->route('asistencias.index')->with('success', 'Asistencia registrada correctamente.');
    }

    public function edit($id)
    {
        $asistencia = Asistencia::findOrFail($id);
        $usuarios = Usuario::orderBy('nombre')->get();
        return view('asistencias.edit', compact('asistencia', 'usuarios'));
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'FK_Id_usuario' => ['required', 'integer', 'exists:usuario,Id_usuario'],
            'fecha_hora' => ['required', 'date'],
        ]);

        $asistencia = Asistencia::findOrFail($id);
        $asistencia->update($datos);

        return redirect()->route('asistencias.index')->with('success', 'Asistencia actualizada.');
    }

    public function destroy($id)
    {
        Asistencia::findOrFail($id)->delete();
        return redirect()->route('asistencias.index')->with('success', 'Registro de asistencia eliminado.');
    }
}