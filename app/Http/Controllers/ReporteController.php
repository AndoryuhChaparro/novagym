<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use App\Models\Usuario;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index()
    {
        $reportes = Reporte::with('usuario')->orderByDesc('Id_reporte')->get();
        $usuarios = Usuario::orderBy('nombre')->get();
        return view('reportes.index', compact('reportes', 'usuarios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'FK_Id_usuario' => ['required', 'integer', 'exists:usuario,Id_usuario'],
            'descripcion' => ['required', 'string', 'max:255'],
            'fecha_creacion' => ['nullable', 'date'],
        ]);

        $datos['fecha_creacion'] = $datos['fecha_creacion'] ?? now()->toDateString();
        Reporte::create($datos);

        return redirect()->route('reportes.index')->with('success', 'Reporte creado correctamente.');
    }

    public function edit($id)
    {
        $reporte = Reporte::findOrFail($id);
        $usuarios = Usuario::orderBy('nombre')->get();
        return view('reportes.edit', compact('reporte', 'usuarios'));
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'FK_Id_usuario' => ['required', 'integer', 'exists:usuario,Id_usuario'],
            'descripcion' => ['required', 'string', 'max:255'],
            'fecha_creacion' => ['required', 'date'],
        ]);

        Reporte::findOrFail($id)->update($datos);
        return redirect()->route('reportes.index')->with('success', 'Reporte actualizado.');
    }

    public function destroy($id)
    {
        Reporte::findOrFail($id)->delete();
        return redirect()->route('reportes.index')->with('success', 'Reporte eliminado.');
    }

    public function exportarCsv()
    {
        $reportes = Reporte::with('usuario')->orderByDesc('Id_reporte')->get();
        $archivo = 'reportes_novagym_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$archivo\"",
        ];

        $callback = function () use ($reportes) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF"); // BOM UTF-8 para Excel
            fputcsv($file, ['ID Reporte', 'Fecha Creacion', 'Usuario', 'Descripcion'], ';');

            foreach ($reportes as $rep) {
                fputcsv($file, [
                    $rep->Id_reporte,
                    $rep->fecha_creacion,
                    $rep->usuario->nombre ?? 'N/A',
                    $rep->descripcion,
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}