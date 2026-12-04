<?php

namespace App\Http\Controllers;

use App\Models\Novedad;
use App\Models\Reporte;
use App\Models\Inventario;
use Illuminate\Http\Request;

class NovedadController extends Controller
{
    public function index()
    {
        $novedades = Novedad::with(['reporte', 'inventario'])->orderByDesc('Id_novedad')->get();
        $reportes = Reporte::orderByDesc('Id_reporte')->get();
        $items = Inventario::orderBy('nombre_item')->get();
        return view('novedades.index', compact('novedades', 'reportes', 'items'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'detalle' => ['required', 'string', 'max:255'],
            'FK_Id_reporte' => ['required', 'integer', 'exists:reporte,Id_reporte'],
            'FK_Id_inventario' => ['required', 'integer', 'exists:inventario,Id_inventario'],
        ]);

        Novedad::create($datos);
        return redirect()->route('novedades.index')->with('success', 'Novedad registrada correctamente.');
    }

    public function edit($id)
    {
        $novedad = Novedad::findOrFail($id);
        $reportes = Reporte::orderByDesc('Id_reporte')->get();
        $items = Inventario::orderBy('nombre_item')->get();
        return view('novedades.edit', compact('novedad', 'reportes', 'items'));
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'detalle' => ['required', 'string', 'max:255'],
            'FK_Id_reporte' => ['required', 'integer', 'exists:reporte,Id_reporte'],
            'FK_Id_inventario' => ['required', 'integer', 'exists:inventario,Id_inventario'],
        ]);

        Novedad::findOrFail($id)->update($datos);
        return redirect()->route('novedades.index')->with('success', 'Novedad actualizada.');
    }

    public function destroy($id)
    {
        Novedad::findOrFail($id)->delete();
        return redirect()->route('novedades.index')->with('success', 'Novedad eliminada.');
    }
}